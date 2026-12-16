@extends('layouts.guest')
@section('title', 'Đăng nhập')
@section('content')
    <h2>Chào mừng trở lại 👋</h2>
    <p class="sub">Đăng nhập để tiếp tục sử dụng thư viện.</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <div class="input-icon">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ten@gmail.com"
                       class="form-control @error('email') is-invalid @enderror" required autofocus>
            </div>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Mật khẩu</label>
            <div class="input-icon">
                <i class="bi bi-lock"></i>
                <input type="password" id="password" name="password" placeholder="••••••••"
                       class="form-control @error('password') is-invalid @enderror" required>
                <button type="button" class="toggle-pass" tabindex="-1" title="Hiện mật khẩu"><i class="bi bi-eye"></i></button>
            </div>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="remember" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Ghi nhớ đăng nhập</label>
        </div>

        <button class="btn btn-brand w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập</button>
    </form>

    <p class="switch-link text-center mt-4 mb-0">Bạn là độc giả mới? <a href="{{ route('register') }}">Đăng ký tài khoản</a></p>
@endsection

