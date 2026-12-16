@extends('layouts.guest')
@section('title', 'Đăng ký độc giả')
@section('content')
    <h2>Tạo tài khoản độc giả</h2>
    <p class="sub">Đăng ký để tra cứu sách và theo dõi lịch sử mượn.</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="full_name">Họ tên <span class="text-danger">*</span></label>
            <div class="input-icon">
                <i class="bi bi-person"></i>
                <input id="full_name" name="full_name" value="{{ old('full_name') }}" placeholder="Nguyễn Văn A"
                       class="form-control @error('full_name') is-invalid @enderror" required autofocus>
            </div>
            @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-7">
                <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                <div class="input-icon">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ten@gmail.com"
                           class="form-control @error('email') is-invalid @enderror" required>
                </div>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-5">
                <label class="form-label" for="phone">Số điện thoại</label>
                <div class="input-icon">
                    <i class="bi bi-telephone"></i>
                    <input id="phone" name="phone" value="{{ old('phone') }}" placeholder="09xx xxx xxx" class="form-control">
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <label class="form-label" for="password">Mật khẩu <span class="text-danger">*</span></label>
                <div class="input-icon">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Tối thiểu 6 ký tự"
                           class="form-control @error('password') is-invalid @enderror" required>
                    <button type="button" class="toggle-pass" tabindex="-1" title="Hiện mật khẩu"><i class="bi bi-eye"></i></button>
                </div>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="password_confirmation">Nhập lại mật khẩu <span class="text-danger">*</span></label>
                <div class="input-icon">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Nhập lại" class="form-control" required>
                    <button type="button" class="toggle-pass" tabindex="-1" title="Hiện mật khẩu"><i class="bi bi-eye"></i></button>
                </div>
            </div>
        </div>

        <button class="btn btn-brand w-100"><i class="bi bi-person-plus me-1"></i> Đăng ký</button>
    </form>

    <p class="switch-link text-center mt-4 mb-0">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
@endsection
