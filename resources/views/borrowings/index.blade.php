@extends('layouts.app')
@section('title', 'Danh sách phiếu mượn')
@section('actions')
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Lập phiếu mượn</a>
@endsection
@section('content')
<div class="card"><div class="card-body">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tên hoặc mã thẻ độc giả...">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">— Tất cả trạng thái —</option>
                <option value="borrowing" @selected(request('status') === 'borrowing')>Đang mượn</option>
                <option value="overdue" @selected(request('status') === 'overdue')>Quá hạn</option>
                <option value="returned" @selected(request('status') === 'returned')>Đã trả</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Tìm</button>
            @if (request()->query())<a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>@endif
        </div>
    </form>

    <div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light"><tr><th>Mã phiếu</th><th>Độc giả</th><th>Sách mượn</th><th>Ngày mượn</th><th>Hạn trả</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
        @forelse ($borrowings as $borrowing)
            <tr class="{{ $borrowing->isOverdue() ? 'table-danger' : '' }}">
                <td><a href="{{ route('borrowings.show', $borrowing) }}" class="fw-semibold text-decoration-none">{{ $borrowing->code }}</a></td>
                <td><a href="{{ route('readers.show', $borrowing->reader) }}" class="text-decoration-none">{{ $borrowing->reader->full_name }}</a><div class="small text-muted">{{ $borrowing->reader->card_number }}</div></td>
                <td class="small">
                    @foreach ($borrowing->details as $detail)
                        <span class="{{ $detail->isReturned() ? 'text-decoration-line-through text-muted' : '' }}">{{ $detail->book->title }} x{{ $detail->quantity }}</span>@if (! $loop->last)<br>@endif
                    @endforeach
                </td>
                <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                <td>{{ $borrowing->due_date->format('d/m/Y') }}</td>
                <td>@include('partials.borrowing-status')</td>
                <td class="text-end text-nowrap">
                    @unless ($borrowing->isReturned())
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline" onsubmit="return confirm('Xác nhận độc giả đã trả toàn bộ sách hôm nay?')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="return_date" value="{{ today()->toDateString() }}">
                            <button class="btn btn-sm btn-success" title="Trả toàn bộ"><i class="bi bi-box-arrow-in-down"></i> Trả</button>
                        </form>
                    @endunless
                    <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-sm btn-outline-secondary" title="Chi tiết"><i class="bi bi-eye"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Không có phiếu mượn nào.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $borrowings->links() }}
</div></div>
@endsection
