@extends('layouts.app')
@section('title', 'Tác giả: '.$author->name)
@section('actions')
    <a href="{{ route('authors.edit', $author) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Sửa</a>
    <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary">Quay lại</a>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><div class="card"><div class="card-body">
        <dl class="mb-0">
            <dt>Email</dt><dd>{{ $author->email ?? '—' }}</dd>
            <dt>Quốc tịch</dt><dd>{{ $author->nationality ?? '—' }}</dd>
            <dt>Tiểu sử</dt><dd class="mb-0">{{ $author->biography ?? '—' }}</dd>
        </dl>
    </div></div></div>
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <h2 class="h6 mb-3">Sách của tác giả ({{ $author->books->count() }})</h2>
        <table class="table">
            <thead class="table-light"><tr><th>Tên sách</th><th>Thể loại</th><th class="text-center">Số lượng</th></tr></thead>
            <tbody>
            @forelse ($author->books as $book)
                <tr><td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td><td>{{ $book->category->name }}</td><td class="text-center">{{ $book->quantity }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Chưa có sách.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div></div>
</div>
@endsection
