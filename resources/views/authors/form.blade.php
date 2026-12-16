@extends('layouts.app')
@section('title', $author->exists ? 'Sửa tác giả' : 'Thêm tác giả')
@section('content')
<div class="card" style="max-width: 720px"><div class="card-body">
    <form method="POST" action="{{ $author->exists ? route('authors.update', $author) : route('authors.store') }}">
        @csrf
        @if ($author->exists) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Tên tác giả <span class="text-danger">*</span></label>
            <input name="name" value="{{ old('name', $author->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $author->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Quốc tịch</label>
                <input name="nationality" value="{{ old('nationality', $author->nationality) }}" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Tiểu sử</label>
            <textarea name="biography" rows="4" class="form-control">{{ old('biography', $author->biography) }}</textarea>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
        <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </form>
</div></div>
@endsection
