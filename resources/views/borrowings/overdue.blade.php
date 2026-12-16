@extends('layouts.app')
@section('title', 'Theo dõi sách quá hạn')
@section('content')
<div class="alert alert-warning">
    <i class="bi bi-calendar-x me-1"></i> Hôm nay {{ today()->format('d/m/Y') }} có <strong>{{ $borrowings->total() }}</strong> phiếu mượn quá hạn trả.
</div>
<div class="card"><div class="card-body">
    <div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light"><tr><th>Mã phiếu</th><th>Độc giả</th><th>Liên hệ</th><th>Sách chưa trả</th><th>Hạn trả</th><th class="text-center">Số ngày quá hạn</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
        @forelse ($borrowings as $borrowing)
            <tr>
                <td><a href="{{ route('borrowings.show', $borrowing) }}" class="fw-semibold">{{ $borrowing->code }}</a></td>
                <td><a href="{{ route('readers.show', $borrowing->reader) }}">{{ $borrowing->reader->full_name }}</a><div class="small text-muted">{{ $borrowing->reader->card_number }}</div></td>
                <td class="small">{{ $borrowing->reader->phone ?? '—' }}<br>{{ $borrowing->reader->email }}</td>
                <td class="small">@foreach ($borrowing->details->whereNull('return_date') as $detail){{ $detail->book->title }} x{{ $detail->quantity }}@if (! $loop->last)<br>@endif @endforeach</td>
                <td>{{ $borrowing->due_date->format('d/m/Y') }}</td>
                <td class="text-center"><span class="badge text-bg-danger fs-6">{{ $borrowing->overdueDays() }}</span></td>
                <td class="text-end text-nowrap">
                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline" onsubmit="return confirm('Xác nhận độc giả đã trả toàn bộ sách hôm nay?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="return_date" value="{{ today()->toDateString() }}">
                        <button class="btn btn-sm btn-success"><i class="bi bi-box-arrow-in-down"></i> Trả</button>
                    </form>
                    <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-sm btn-outline-primary" title="Gia hạn"><i class="bi bi-calendar-plus"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4"><i class="bi bi-emoji-smile"></i> Không có sách nào quá hạn.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    {{ $borrowings->links() }}
</div></div>
@endsection
