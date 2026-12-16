@extends('layouts.app')
@section('title', auth()->user()->isStaff() ? 'Quản lý sách' : 'Tra cứu sách')
@section('actions')
    @can('manage-library')
    <a href="{{ route('books.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm sách</a>
    @endcan
@endsection
@section('content')
<div class="card"><div class="card-body">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên sách hoặc tác giả...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select" onchange="this.form.submit()">
                <option value="">— Tất cả thể loại —</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        @if (request('author_id'))<input type="hidden" name="author_id" value="{{ request('author_id') }}">@endif
        <div class="col-auto">
            <button class="btn btn-primary">Tìm</button>
            @if (request()->query())<a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>@endif
        </div>
    </form>

    <p class="text-muted small mb-2">Tìm thấy {{ $books->total() }} đầu sách</p>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light"><tr><th>#</th><th>Tên sách</th><th>Tác giả</th><th>Thể loại</th><th>Năm XB</th><th class="text-center">Tổng</th><th class="text-center">Đang mượn</th><th class="text-center">Còn lại</th>@can('manage-library')<th class="text-end">Thao tác</th>@endcan</tr></thead>
        <tbody>
        @forelse ($books as $book)
            <tr>
                <td>{{ $books->firstItem() + $loop->index }}</td>
                <td><a href="{{ route('books.show', $book) }}" class="fw-semibold text-decoration-none">{{ $book->title }}</a>
                    @if ($book->isbn)<div class="small text-muted">ISBN: {{ $book->isbn }}</div>@endif</td>
                <td><a href="{{ route('books.index', ['author_id' => $book->author_id]) }}" class="text-decoration-none">{{ $book->author->name }}</a></td>
                <td><span class="badge text-bg-light border">{{ $book->category->name }}</span></td>
                <td>{{ $book->publish_year ?? '—' }}</td>
                <td class="text-center">{{ $book->quantity }}</td>
                <td class="text-center">{{ $book->borrowedQuantity() }}</td>
                <td class="text-center"><span class="badge text-bg-{{ $book->availableQuantity() > 0 ? 'success' : 'danger' }}">{{ $book->availableQuantity() }}</span></td>
                @can('manage-library')
                <td class="text-end text-nowrap">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete-button', ['action' => route('books.destroy', $book), 'confirm' => 'Xóa sách này?'])
                </td>
                @endcan
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted py-4">Không tìm thấy sách nào.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $books->links() }}
</div></div>
@endsection
