@extends('layouts.app')
@section('title', $user->exists ? 'Sửa tài khoản' : 'Thêm tài khoản')
@section('content')
<div class="card" style="max-width: 720px"><div class="card-body">
    <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                <input name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email đăng nhập <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Mật khẩu @if ($user->exists)<small class="text-muted">(để trống nếu không đổi)</small>@else<span class="text-danger">*</span>@endif</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" @required(! $user->exists)>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Nhập lại mật khẩu</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Vai trò <span class="text-danger">*</span></label>
                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                    @foreach (App\Models\User::ROLES as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3" id="reader-field">
                <label class="form-label">Hồ sơ độc giả <span class="text-danger">*</span></label>
                <select name="reader_id" class="form-select @error('reader_id') is-invalid @enderror">
                    <option value="">— Chọn độc giả —</option>
                    @foreach ($readers as $reader)
                        <option value="{{ $reader->id }}" @selected(old('reader_id', $user->reader_id) == $reader->id)>{{ $reader->card_number }} - {{ $reader->full_name }}</option>
                    @endforeach
                </select>
                @error('reader_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Chỉ hiện các độc giả chưa có tài khoản.</div>
            </div>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </form>
</div></div>
@endsection
@push('scripts')
<script>
    const role = document.getElementById('role'), field = document.getElementById('reader-field');
    const toggle = () => field.style.display = role.value === 'reader' ? '' : 'none';
    role.addEventListener('change', toggle); toggle();
</script>
@endpush
