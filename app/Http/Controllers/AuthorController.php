<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $authors = Author::withCount('books')
            ->when($request->q, fn ($q, $kw) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$kw}%")
                ->orWhere('email', 'like', "%{$kw}%")))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('authors.index', compact('authors'));
    }

    public function create()
    {
        return view('authors.form', ['author' => new Author]);
    }

    public function store(Request $request)
    {
        Author::create($this->validated($request));

        return redirect()->route('authors.index')->with('success', 'Đã thêm tác giả mới.');
    }

    public function show(Author $author)
    {
        $author->load('books.category');

        return view('authors.show', compact('author'));
    }

    public function edit(Author $author)
    {
        return view('authors.form', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        $author->update($this->validated($request, $author));

        return redirect()->route('authors.index')->with('success', 'Đã cập nhật tác giả.');
    }

    public function destroy(Author $author)
    {
        if ($author->books()->exists()) {
            return back()->with('error', 'Không thể xóa: tác giả "'.$author->name.'" vẫn còn sách trong thư viện.');
        }

        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Đã xóa tác giả.');
    }

    private function validated(Request $request, ?Author $author = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('authors')->ignore($author)],
            'nationality' => ['nullable', 'string', 'max:100'],
            'biography' => ['nullable', 'string'],
        ], [], [
            'name' => 'tên tác giả', 'nationality' => 'quốc tịch', 'biography' => 'tiểu sử',
        ]);
    }
}
