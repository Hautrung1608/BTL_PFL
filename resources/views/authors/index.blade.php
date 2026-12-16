@extends('layouts.app')
@section('title', 'Quản lý tác giả')
@section('actions')
    <a href="{{ route('authors.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm tác giả</a>
@endsection
@section('content')
<div class="card"><div class="card-body">
    @include('partials.search', ['placeholder' => 'Tên hoặc email tác giả...'])
    <table class="table table-hover">
        <thead class="table-light"><tr><th>#</th><th>Tên tác giả</th><th>Email</th><th>Quốc tịch</th><th class="text-center">Số đầu sách</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
        @forelse ($authors as $author)
            <tr>
                <td>{{ $authors->firstItem() + $loop->index }}</td>
                <td><a href="{{ route('authors.show', $author) }}" class="fw-semibold text-decoration-none">{{ $author->name }}</a></td>
                <td>{{ $author->email ?? '—' }}</td>
                <td>{{ $author->nationality ?? '—' }}</td>
                <td class="text-center"><a href="{{ route('books.index', ['author_id' => $author->id]) }}" class="badge text-bg-secondary text-decoration-none">{{ $author->books_count }}</a></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete-button', ['action' => route('authors.destroy', $author), 'confirm' => 'Xóa tác giả này?'])
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Chưa có tác giả nào.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $authors->links() }}
</div></div>
@endsection
