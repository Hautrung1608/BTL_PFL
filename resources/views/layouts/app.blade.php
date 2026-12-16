<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Trang chủ') · Thư viện trực tuyến</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-w: 240px; --brand: #1f4e79; }
        body { background: #f4f6f9; }
        .sidebar { width: var(--sidebar-w); height: 100vh; overflow-y: auto; background: var(--brand); position: fixed; top: 0; left: 0; display: flex; flex-direction: column; }
        .sidebar .user-box { margin-top: auto; padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,.12); }
        .sidebar .brand { color: #fff; font-weight: 600; font-size: 1.1rem; padding: 1.1rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,.12); }
        .sidebar .nav-link { color: rgba(255,255,255,.78); padding: .6rem 1.25rem; border-left: 3px solid transparent; }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.06); }
        .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.12); border-left-color: #ffc107; }
        .sidebar .nav-link i { width: 1.4rem; display: inline-block; }
        .sidebar .section { color: rgba(255,255,255,.45); font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; padding: 1rem 1.25rem .3rem; }
        main { margin-left: var(--sidebar-w); }
        .card { border: 0; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .stat-card .icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .table > :not(caption) > * > * { vertical-align: middle; }
        @media (max-width: 768px) { .sidebar { position: static; width: 100%; height: auto; } main { margin-left: 0; } }
    </style>
</head>
<body>
<nav class="sidebar">
    <div class="brand"><i class="bi bi-book-half me-2"></i>Thư viện trực tuyến</div>
    <ul class="nav flex-column py-2">
        @can('manage-library')
            <li><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Thống kê</a></li>
            <li class="section">Danh mục</li>
            <li><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}"><i class="bi bi-journal-bookmark"></i> Sách</a></li>
            @can('admin')
                <li><a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><i class="bi bi-tags"></i> Thể loại</a></li>
                <li><a class="nav-link {{ request()->routeIs('authors.*') ? 'active' : '' }}" href="{{ route('authors.index') }}"><i class="bi bi-person-badge"></i> Tác giả</a></li>
            @endcan
            <li><a class="nav-link {{ request()->routeIs('readers.*') ? 'active' : '' }}" href="{{ route('readers.index') }}"><i class="bi bi-people"></i> Độc giả</a></li>
            <li class="section">Mượn trả</li>
            <li><a class="nav-link {{ request()->routeIs('borrowings.create') ? 'active' : '' }}" href="{{ route('borrowings.create') }}"><i class="bi bi-plus-square"></i> Lập phiếu mượn</a></li>
            <li><a class="nav-link {{ request()->routeIs('borrowings.*') && ! request()->routeIs('borrowings.create', 'borrowings.overdue') ? 'active' : '' }}" href="{{ route('borrowings.index') }}"><i class="bi bi-card-checklist"></i> Phiếu mượn</a></li>
            <li><a class="nav-link {{ request()->routeIs('borrowings.overdue') ? 'active' : '' }}" href="{{ route('borrowings.overdue') }}"><i class="bi bi-exclamation-triangle"></i> Sách quá hạn</a></li>
            @can('admin')
                <li class="section">Hệ thống</li>
                <li><a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-person-gear"></i> Tài khoản</a></li>
            @endcan
        @else
            <li><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}"><i class="bi bi-search"></i> Tra cứu sách</a></li>
            @can('reader')
                <li><a class="nav-link {{ request()->routeIs('my-borrowings') ? 'active' : '' }}" href="{{ route('my-borrowings') }}"><i class="bi bi-clock-history"></i> Lịch sử mượn của tôi</a></li>
            @endcan
        @endcan
    </ul>

    <div class="user-box">
        <div class="text-white fw-semibold text-truncate"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</div>
        <div class="small mb-2" style="color: rgba(255,255,255,.6)">{{ auth()->user()->roleLabel() }}</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
        </form>
    </div>
</nav>

<main class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="h4 mb-0">@yield('title')</h1>
        <div>@yield('actions')</div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-x-circle me-1"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Vui lòng kiểm tra lại dữ liệu:</strong>
            <ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
