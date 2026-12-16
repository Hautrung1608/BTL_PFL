@extends('layouts.app')
@section('title', 'Quản lý thể loại')
@section('actions')
    <a href="{{ route('categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm thể loại</a>
@endsection
@section('content')
<div class="card"><div class="card-body">
    @include('partials.search', ['placeholder' => 'Tên thể loại...'])
    <table class="table table-hover">
        <thead class="table-light"><tr><th>#</th><th>Tên thể loại</th><th>Mô tả</th><th class="text-center">Số đầu sách</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $categories->firstItem() + $loop->index }}</td>
                <td class="fw-semibold">{{ $category->name }}</td>
                <td class="text-muted">{{ Str::limit($category->description, 80) }}</td>
                <td class="text-center"><a href="{{ route('books.index', ['category_id' => $category->id]) }}" class="badge text-bg-secondary text-decoration-none">{{ $category->books_count }}</a></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete-button', ['action' => route('categories.destroy', $category), 'confirm' => 'Xóa thể loại này?'])
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Chưa có thể loại nào.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $categories->links() }}
</div></div>
@endsection
