<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Thư viện trực tuyến</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-900: #0f2f4f;
            --brand-700: #1f4e79;
            --brand-500: #2e75b6;
            --accent: #f2b544;
        }
        * { font-family: 'Be Vietnam Pro', system-ui, sans-serif; }
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            background:
                radial-gradient(circle at 15% 20%, rgba(255,255,255,.08) 0, transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(242,181,68,.12) 0, transparent 45%),
                linear-gradient(135deg, var(--brand-900) 0%, var(--brand-700) 55%, var(--brand-500) 100%);
        }

        .auth-shell {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 60px -15px rgba(0,0,0,.45);
        }

        /* ----- Cột trái: giới thiệu ----- */
        .auth-aside {
            position: relative;
            padding: 3rem 2.75rem;
            color: #fff;
            background: linear-gradient(160deg, var(--brand-700) 0%, var(--brand-900) 100%);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .auth-aside::before, .auth-aside::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
        }
        .auth-aside::before { width: 320px; height: 320px; right: -120px; bottom: -120px; }
        .auth-aside::after { width: 180px; height: 180px; right: 60px; bottom: 80px; background: rgba(242,181,68,.12); }
        .auth-aside > * { position: relative; z-index: 1; }
        .brand-mark {
            width: 52px; height: 52px; border-radius: 14px;
            display: grid; place-items: center;
            background: rgba(255,255,255,.12);
            font-size: 1.6rem; color: var(--accent);
        }
        .auth-aside h1 { font-size: 1.9rem; font-weight: 700; line-height: 1.25; margin: 1.75rem 0 .75rem; }
        .auth-aside .lead-text { color: rgba(255,255,255,.75); margin-bottom: 2rem; }
        .feature { display: flex; gap: .9rem; align-items: flex-start; margin-bottom: 1.1rem; }
        .feature i {
            flex-shrink: 0; width: 38px; height: 38px; border-radius: 10px;
            display: grid; place-items: center;
            background: rgba(255,255,255,.1); color: var(--accent); font-size: 1.1rem;
        }
        .feature strong { display: block; font-weight: 600; }
        .feature span { color: rgba(255,255,255,.65); font-size: .875rem; }
        .auth-aside .foot { margin-top: auto; padding-top: 2rem; font-size: .8rem; color: rgba(255,255,255,.5); }

        /* ----- Cột phải: form ----- */
        .auth-main { padding: 3rem 2.75rem; display: flex; flex-direction: column; justify-content: center; }
        .auth-main h2 { font-size: 1.5rem; font-weight: 700; color: var(--brand-900); margin-bottom: .25rem; }
        .auth-main .sub { color: #6b7785; margin-bottom: 1.75rem; }
        .form-label { font-weight: 500; font-size: .9rem; color: #34404d; }
        .input-icon { position: relative; }
        .input-icon > i {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #98a4b3; pointer-events: none; z-index: 5;
        }
        .input-icon .form-control { padding-left: 2.6rem; }
        .input-icon:has(.toggle-pass) .form-control { padding-right: 2.6rem; }
        .input-icon .form-control::placeholder { color: #a7b1bd; }
        .input-icon .toggle-pass {
            position: absolute; right: 6px; top: 50%; transform: translateY(-50%);
            border: 0; background: none; color: #98a4b3; padding: .35rem .5rem; z-index: 5;
        }
        .input-icon .toggle-pass:hover { color: var(--brand-700); }
        .form-control {
            height: 46px; border-radius: 10px; border-color: #dde3ea; background: #f8fafc;
        }
        .form-control:focus { background: #fff; border-color: var(--brand-500); box-shadow: 0 0 0 .2rem rgba(46,117,182,.15); }
        .form-control.is-invalid { background-image: none; }
        .invalid-feedback { display: block; }
        .btn-brand {
            height: 48px; border-radius: 10px; font-weight: 600;
            background: var(--brand-700); border: 0; color: #fff;
            transition: background .15s, transform .15s;
        }
        .btn-brand:hover { background: var(--brand-900); color: #fff; transform: translateY(-1px); }
        .switch-link { color: #6b7785; font-size: .9rem; }
        .switch-link a { color: var(--brand-500); font-weight: 600; text-decoration: none; }
        .switch-link a:hover { text-decoration: underline; }

        .demo-box { margin-top: 1.75rem; border: 1px dashed #cfd8e3; border-radius: 12px; padding: .9rem 1rem; background: #f8fafc; }
        .demo-box .title { font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #6b7785; margin-bottom: .5rem; }
        .demo-account {
            display: flex; justify-content: space-between; align-items: center; width: 100%;
            border: 0; background: none; padding: .35rem .25rem; border-radius: 8px; font-size: .875rem; text-align: left;
        }
        .demo-account:hover { background: #eaf1f9; }
        .demo-account .role { font-weight: 600; color: var(--brand-700); }
        .demo-account .mail { color: #6b7785; }

        @media (max-width: 860px) {
            .auth-shell { grid-template-columns: minmax(0, 1fr); max-width: 480px; }
            .demo-account { flex-wrap: wrap; gap: .1rem .75rem; }
            .auth-aside { padding: 2rem; }
            .auth-aside h1 { font-size: 1.5rem; margin-top: 1.25rem; }
            .auth-aside .features, .auth-aside .foot { display: none; }
            .auth-aside .lead-text { margin-bottom: 0; }
            .auth-main { padding: 2rem; }
        }
    </style>
</head>
<body>
<div class="auth-shell">
    <aside class="auth-aside">
        <div class="brand-mark"><i class="bi bi-book-half"></i></div>
        <h1>Thư viện<br>trực tuyến</h1>
        <p class="lead-text">Tra cứu sách, theo dõi phiếu mượn và quản lý thư viện ở một nơi.</p>

        <div class="features">
            <div class="feature">
                <i class="bi bi-search"></i>
                <div><strong>Tra cứu nhanh</strong><span>Tìm sách theo tên, tác giả, thể loại</span></div>
            </div>
            <div class="feature">
                <i class="bi bi-arrow-left-right"></i>
                <div><strong>Mượn &amp; trả dễ dàng</strong><span>Theo dõi hạn trả và sách quá hạn</span></div>
            </div>
            <div class="feature">
                <i class="bi bi-bar-chart-line"></i>
                <div><strong>Thống kê trực quan</strong><span>Sách được mượn nhiều nhất, độc giả, tồn kho</span></div>
            </div>
        </div>

        <div class="foot">© {{ date('Y') }} Hệ thống quản lý thư viện</div>
    </aside>

    <main class="auth-main">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</div>

<script>
    // Ẩn / hiện mật khẩu
    document.querySelectorAll('.toggle-pass').forEach(btn => btn.addEventListener('click', () => {
        const input = btn.parentElement.querySelector('input');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    }));
</script>
@stack('scripts')
</body>
</html>
