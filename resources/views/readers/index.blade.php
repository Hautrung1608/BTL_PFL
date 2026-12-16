@extends('layouts.app')
@section('title', 'Quản lý độc giả')
@section('actions')
    <a href="{{ route('readers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm độc giả</a>
@endsection
@section('content')
<div class="card"><div class="card-body">
    @include('partials.search', ['placeholder' => 'Tên, mã thẻ, email, số điện thoại...'])
    <div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light"><tr><th>Mã thẻ</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th class="text-center">Đang mượn</th><th class="text-center">Tổng phiếu</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
        @forelse ($readers as $reader)
            <tr>
                <td><code>{{ $reader->card_number }}</code></td>
                <td><a href="{{ route('readers.show', $reader) }}" class="fw-semibold text-decoration-none">{{ $reader->full_name }}</a></td>
                <td>{{ $reader->email ?? '—' }}</td>
                <td>{{ $reader->phone ?? '—' }}</td>
                <td class="text-center">@if ($reader->active_borrowings_count)<span class="badge text-bg-primary">{{ $reader->active_borrowings_count }}</span>@else 0 @endif</td>
                <td class="text-center">{{ $reader->borrowings_count }}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('borrowings.create', ['reader_id' => $reader->id]) }}" class="btn btn-sm btn-outline-success" title="Lập phiếu mượn"><i class="bi bi-journal-plus"></i></a>
                    <a href="{{ route('readers.edit', $reader) }}" class="btn btn-sm btn-outline-primary" title="Sửa"><i class="bi bi-pencil"></i></a>
                    @include('partials.delete-button', ['action' => route('readers.destroy', $reader), 'confirm' => 'Xóa độc giả này? Lịch sử mượn của độc giả cũng sẽ bị xóa.'])
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Chưa có độc giả nào.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $readers->links() }}
</div></div>
@endsection
