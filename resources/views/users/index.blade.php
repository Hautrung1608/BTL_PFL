@extends('layouts.app')
@section('title', 'Quản lý tài khoản')
@section('actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm tài khoản</a>
@endsection
@section('content')
<div class="card"><div class="card-body">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tên hoặc email...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select" onchange="this.form.submit()">
                <option value="">— Tất cả vai trò —</option>
                @foreach (App\Models\User::ROLES as $value => $label)
                    <option value="{{ $value }}" @selected(request('role') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Tìm</button>
            @if (request()->query())<a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>@endif
        </div>
    </form>
    <table class="table table-hover">
        <thead class="table-light"><tr><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Hồ sơ độc giả</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
        @forelse ($users as $user)
            @php($color = ['admin' => 'danger', 'librarian' => 'primary', 'reader' => 'secondary'][$user->role] ?? 'light')
            <tr>
                <td class="fw-semibold">{{ $user->name }} @if ($user->is(auth()->user()))<span class="badge text-bg-light border">Bạn</span>@endif</td>
                <td>{{ $user->email }}</td>
                <td><span class="badge text-bg-{{ $color }}">{{ $user->roleLabel() }}</span></td>
                <td>@if ($user->reader)<a href="{{ route('readers.show', $user->reader) }}">{{ $user->reader->card_number }} - {{ $user->reader->full_name }}</a>@else — @endif</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
                    @unless ($user->is(auth()->user()))
                        @include('partials.delete-button', ['action' => route('users.destroy', $user), 'confirm' => 'Xóa tài khoản này?'])
                    @endunless
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Không có tài khoản nào.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $users->links() }}
</div></div>
@endsection
