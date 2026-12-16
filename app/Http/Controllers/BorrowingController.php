<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Reader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $borrowings = Borrowing::with('reader', 'details.book')
            ->when($request->status, function ($q, $status) {
                match ($status) {
                    'borrowing' => $q->borrowing(),
                    'returned' => $q->returned(),
                    'overdue' => $q->overdue(),
                    default => null,
                };
            })
            ->when($request->q, fn ($q, $kw) => $q->whereHas('reader', fn ($r) => $r
                ->where('full_name', 'like', "%{$kw}%")
                ->orWhere('card_number', 'like', "%{$kw}%")))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('borrowings.index', compact('borrowings'));
    }

    /** Theo dõi sách quá hạn. */
    public function overdue()
    {
        $borrowings = Borrowing::overdue()->with('reader', 'details.book')->orderBy('due_date')->paginate(15);

        return view('borrowings.overdue', compact('borrowings'));
    }

    /** Lập phiếu mượn. */
    public function create(Request $request)
    {
        return view('borrowings.create', [
            'readers' => Reader::orderBy('full_name')->get(),
            'books' => Book::with('author')->withBorrowedCount()->orderBy('title')->get(),
            'selectedReader' => $request->reader_id,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reader_id' => ['required', 'exists:readers,id'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'note' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.book_id' => ['required', 'distinct', 'exists:books,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Phiếu mượn phải có ít nhất một cuốn sách.',
            'items.*.book_id.distinct' => 'Một đầu sách chỉ được chọn một lần.',
        ], [
            'reader_id' => 'độc giả', 'borrow_date' => 'ngày mượn', 'due_date' => 'ngày trả dự kiến',
            'items.*.book_id' => 'sách', 'items.*.quantity' => 'số lượng',
        ]);

        $borrowing = DB::transaction(function () use ($data) {
            $books = Book::withBorrowedCount()
                ->whereIn('id', collect($data['items'])->pluck('book_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($data['items'] as $i => $item) {
                $book = $books[$item['book_id']];
                if ($item['quantity'] > $book->availableQuantity()) {
                    throw ValidationException::withMessages([
                        "items.$i.quantity" => "Sách \"{$book->title}\" chỉ còn {$book->availableQuantity()} cuốn.",
                    ]);
                }
            }

            $borrowing = Borrowing::create([
                'reader_id' => $data['reader_id'],
                'borrow_date' => $data['borrow_date'],
                'due_date' => $data['due_date'],
                'note' => $data['note'] ?? null,
                'status' => Borrowing::STATUS_BORROWING,
            ]);

            $borrowing->details()->createMany(collect($data['items'])->map(fn ($item) => [
                'book_id' => $item['book_id'],
                'quantity' => $item['quantity'],
            ])->all());

            return $borrowing;
        });

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Đã lập phiếu mượn '.$borrowing->code.'.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load('reader', 'details.book.author');

        return view('borrowings.show', compact('borrowing'));
    }

    /** Sửa phiếu: gia hạn ngày trả dự kiến / ghi chú. */
    public function edit(Borrowing $borrowing)
    {
        $borrowing->load('reader', 'details.book');

        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $data = $request->validate([
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'note' => ['nullable', 'string'],
        ], [], ['borrow_date' => 'ngày mượn', 'due_date' => 'ngày trả dự kiến']);

        $borrowing->update($data);

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Đã cập nhật phiếu mượn.');
    }

    /** Trả toàn bộ sách còn lại trong phiếu. */
    public function returnAll(Request $request, Borrowing $borrowing)
    {
        $returnDate = $this->validateReturnDate($request, $borrowing);

        DB::transaction(function () use ($borrowing, $returnDate) {
            $borrowing->details()->whereNull('return_date')->update(['return_date' => $returnDate]);
            $borrowing->refreshStatus();
        });

        return back()->with('success', 'Đã ghi nhận trả toàn bộ sách của phiếu '.$borrowing->code.'.');
    }

    /** Trả một đầu sách trong phiếu (cập nhật return_date của chi tiết). */
    public function returnDetail(Request $request, BorrowingDetail $detail)
    {
        if ($detail->isReturned()) {
            return back()->with('error', 'Sách này đã được trả trước đó.');
        }

        $returnDate = $this->validateReturnDate($request, $detail->borrowing);

        DB::transaction(function () use ($detail, $returnDate) {
            $detail->update(['return_date' => $returnDate]);
            $detail->borrowing->refreshStatus();
        });

        return back()->with('success', 'Đã ghi nhận trả sách "'.$detail->book->title.'".');
    }

    /** Hoàn tác trả sách (khi ghi nhận nhầm). */
    public function undoReturn(BorrowingDetail $detail)
    {
        $book = $detail->book;
        if ($detail->quantity > $book->availableQuantity()) {
            return back()->with('error', 'Không thể hoàn tác: sách "'.$book->title.'" không còn đủ số lượng trong kho.');
        }

        DB::transaction(function () use ($detail) {
            $detail->update(['return_date' => null]);
            $detail->borrowing->refreshStatus();
        });

        return back()->with('success', 'Đã hoàn tác trả sách "'.$book->title.'".');
    }

    public function destroy(Borrowing $borrowing)
    {
        $borrowing->delete(); // chi tiết phiếu tự xóa (cascade)

        return redirect()->route('borrowings.index')->with('success', 'Đã xóa phiếu mượn.');
    }

    private function validateReturnDate(Request $request, Borrowing $borrowing): string
    {
        return $request->validate([
            'return_date' => ['required', 'date', 'after_or_equal:'.$borrowing->borrow_date->toDateString()],
        ], [], ['return_date' => 'ngày trả'])['return_date'];
    }
}
