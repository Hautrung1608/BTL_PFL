@extends('layouts.app')
@section('title', $reader->exists ? 'Sửa độc giả' : 'Thêm độc giả')
@section('content')
<div class="card" style="max-width: 900px"><div class="card-body">
    <form method="POST" action="{{ $reader->exists ? route('readers.update', $reader) : route('readers.store') }}">
        @csrf
        @if ($reader->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Mã thẻ <span class="text-danger">*</span></label>
                <input name="card_number" value="{{ old('card_number', $reader->card_number) }}" class="form-control @error('card_number') is-invalid @enderror" required>
                @error('card_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8 mb-3">
                <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                <input name="full_name" value="{{ old('full_name', $reader->full_name) }}" class="form-control @error('full_name') is-invalid @enderror" required>
                @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $reader->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Số điện thoại</label>
                <input name="phone" value="{{ old('phone', $reader->phone) }}" class="form-control">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Ngày sinh</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $reader->date_of_birth?->format('Y-m-d')) }}" class="form-control @error('date_of_birth') is-invalid @enderror">
                @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">Địa chỉ</label>
                <input name="address" value="{{ old('address', $reader->address) }}" class="form-control">
            </div>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
        <a href="{{ route('readers.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </form>
</div></div>
@endsection
