@extends('layouts.app')
@section('title', $category->exists ? 'Sửa thể loại' : 'Thêm thể loại')
@section('content')
<div class="card" style="max-width: 720px"><div class="card-body">
    <form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Tên thể loại <span class="text-danger">*</span></label>
            <input name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </form>
</div></div>
@endsection
