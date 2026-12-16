<?php

namespace App\Http\Controllers;

use App\Models\Reader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReaderController extends Controller
{
    public function index(Request $request)
    {
        $readers = Reader::withCount(['borrowings', 'activeBorrowings'])
            ->when($request->q, fn ($q, $kw) => $q->where(fn ($w) => $w
                ->where('full_name', 'like', "%{$kw}%")
                ->orWhere('card_number', 'like', "%{$kw}%")
                ->orWhere('phone', 'like', "%{$kw}%")
                ->orWhere('email', 'like', "%{$kw}%")))
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('readers.index', compact('readers'));
    }

    public function create()
    {
        $reader = new Reader(['card_number' => Reader::nextCardNumber()]);

        return view('readers.form', compact('reader'));
    }

    public function store(Request $request)
    {
        Reader::create($this->validated($request));

        return redirect()->route('readers.index')->with('success', 'Đã thêm độc giả mới.');
    }

    public function show(Reader $reader)
    {
        $borrowings = $reader->borrowings()->with('details.book')->latest('id')->paginate(10);

        return view('readers.show', compact('reader', 'borrowings'));
    }

    public function edit(Reader $reader)
    {
        return view('readers.form', compact('reader'));
    }

    public function update(Request $request, Reader $reader)
    {
        $reader->update($this->validated($request, $reader));

        return redirect()->route('readers.index')->with('success', 'Đã cập nhật độc giả.');
    }

    public function destroy(Reader $reader)
    {
        if ($reader->activeBorrowings()->exists()) {
            return back()->with('error', 'Không thể xóa: độc giả "'.$reader->full_name.'" còn sách chưa trả.');
        }

        $reader->delete();

        return redirect()->route('readers.index')->with('success', 'Đã xóa độc giả.');
    }

    private function validated(Request $request, ?Reader $reader = null): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('readers')->ignore($reader)],
            'phone' => ['nullable', 'string', 'max:20'],
            'card_number' => ['required', 'string', 'max:20', Rule::unique('readers')->ignore($reader)],
            'address' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
        ], [], [
            'full_name' => 'họ tên', 'phone' => 'số điện thoại', 'card_number' => 'mã thẻ',
            'address' => 'địa chỉ', 'date_of_birth' => 'ngày sinh',
        ]);
    }
}
