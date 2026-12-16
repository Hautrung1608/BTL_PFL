@extends('layouts.app')
@section('title', $book->exists ? 'Sửa sách' : 'Thêm sách')
@section('content')
<div class="card" style="max-width: 900px"><div class="card-body">
    <form method="POST" action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}">
        @csrf
        @if ($book->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label">Tên sách <span class="text-danger">*</span></label>
                <input name="title" value="{{ old('title', $book->title) }}" class="form-control @error('title') is-invalid @enderror" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">ISBN</label>
                <input name="isbn" value="{{ old('isbn', $book->isbn) }}" class="form-control @error('isbn') is-invalid @enderror">
                @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Thể loại <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">— Chọn thể loại —</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tác giả <span class="text-danger">*</span></label>
                <select name="author_id" class="form-select @error('author_id') is-invalid @enderror" required>
                    <option value="">— Chọn tác giả —</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>{{ $author->name }}</option>
                    @endforeach
                </select>
                @error('author_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @can('admin')<a href="{{ route('authors.create') }}" class="small" target="_blank">+ Thêm tác giả mới</a>@endcan
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nhà xuất bản</label>
                <input name="publisher" value="{{ old('publisher', $book->publisher) }}" class="form-control">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Năm xuất bản</label>
                <input type="number" name="publish_year" value="{{ old('publish_year', $book->publish_year) }}" class="form-control @error('publish_year') is-invalid @enderror">
                @error('publish_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Số lượng <span class="text-danger">*</span></label>
                <input type="number" min="0" name="quantity" value="{{ old('quantity', $book->quantity ?? 1) }}" class="form-control @error('quantity') is-invalid @enderror" required>
                @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $book->description) }}</textarea>
            </div>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </form>
</div></div>
@endsection
