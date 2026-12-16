<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category', 'author')
            ->withBorrowedCount()
            ->search($request->q)
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->author_id, fn ($q, $id) => $q->where('author_id', $id))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        return view('books.form', $this->formData(new Book));
    }

    public function store(Request $request)
    {
        Book::create($this->validated($request));

        return redirect()->route('books.index')->with('success', 'Đã thêm sách mới.');
    }

    public function show(Request $request, Book $book)
    {
        $book->load('category', 'author');

        // Lịch sử mượn của sách chỉ hiển thị cho admin / thủ thư
        $details = $request->user()->can('manage-library')
            ? $book->borrowingDetails()->with('borrowing.reader')->latest('id')->paginate(10)
            : null;

        return view('books.show', compact('book', 'details'));
    }

    public function edit(Book $book)
    {
        return view('books.form', $this->formData($book));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request, $book);

        if ($data['quantity'] < $book->borrowedQuantity()) {
            return back()->withInput()->withErrors([
                'quantity' => 'Số lượng không được nhỏ hơn số cuốn đang được mượn ('.$book->borrowedQuantity().').',
            ]);
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Đã cập nhật sách.');
    }

    public function destroy(Book $book)
    {
        if ($book->borrowedQuantity() > 0) {
            return back()->with('error', 'Không thể xóa: sách "'.$book->title.'" đang có người mượn.');
        }
        if ($book->borrowingDetails()->exists()) {
            return back()->with('error', 'Không thể xóa: sách "'.$book->title.'" đã có trong lịch sử phiếu mượn.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Đã xóa sách.');
    }

    private function formData(Book $book): array
    {
        return [
            'book' => $book,
            'categories' => Category::orderBy('name')->get(),
            'authors' => Author::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author_id' => ['required', 'exists:authors,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books')->ignore($book)],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publish_year' => ['nullable', 'integer', 'min:1000', 'max:'.date('Y')],
            'description' => ['nullable', 'string'],
        ], [], [
            'title' => 'tên sách', 'author_id' => 'tác giả', 'category_id' => 'thể loại',
            'quantity' => 'số lượng', 'publisher' => 'nhà xuất bản',
            'publish_year' => 'năm xuất bản', 'description' => 'mô tả',
        ]);
    }
}
