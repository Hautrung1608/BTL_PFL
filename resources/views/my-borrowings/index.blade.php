@extends('layouts.app')
@section('title', 'Lịch sử mượn sách của tôi')
@section('content')
@if (! $reader)
    <div class="alert alert-warning">Tài khoản của bạn chưa được liên kết với hồ sơ độc giả. Vui lòng liên hệ thủ thư.</div>
@else
    @php($overdue = $reader->borrowings()->overdue()->count())
    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card"><div class="card-body">
            <div class="text-muted small">Mã thẻ độc giả</div><div class="fs-5 fw-semibold"><code>{{ $reader->card_number }}</code></div>
        </div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body">
            <div class="text-muted small">Phiếu đang mượn</div><div class="fs-5 fw-semibold">{{ $reader->activeBorrowings()->count() }}</div>
        </div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body">
            <div class="text-muted small">Phiếu quá hạn</div><div class="fs-5 fw-semibold {{ $overdue ? 'text-danger' : '' }}">{{ $overdue }}</div>
        </div></div></div>
    </div>
    @if ($overdue)
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> Bạn có {{ $overdue }} phiếu mượn đã quá hạn. Vui lòng trả sách sớm cho thư viện.</div>
    @endif

    @forelse ($borrowings as $borrowing)
        <div class="card mb-3 {{ $borrowing->isOverdue() ? 'border border-danger' : '' }}"><div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                <div><span class="fw-semibold">Phiếu {{ $borrowing->code }}</span>
                    <span class="text-muted small ms-2">Mượn {{ $borrowing->borrow_date->format('d/m/Y') }} · Hạn trả {{ $borrowing->due_date->format('d/m/Y') }}</span></div>
                <div>@include('partials.borrowing-status')</div>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Tên sách</th><th>Tác giả</th><th class="text-center">SL</th><th>Ngày trả</th></tr></thead>
                <tbody>
                @foreach ($borrowing->details as $detail)
                    <tr>
                        <td><a href="{{ route('books.show', $detail->book) }}">{{ $detail->book->title }}</a></td>
                        <td>{{ $detail->book->author->name }}</td>
                        <td class="text-center">{{ $detail->quantity }}</td>
                        <td>
                            @if ($detail->isReturned())
                                <span class="text-{{ $detail->isLate() ? 'warning-emphasis' : 'success' }}">{{ $detail->return_date->format('d/m/Y') }}{{ $detail->isLate() ? ' (trễ hạn)' : '' }}</span>
                            @else
                                <span class="text-muted">Chưa trả</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div></div>
    @empty
        <div class="card"><div class="card-body text-center text-muted py-5">Bạn chưa mượn sách nào. <a href="{{ route('books.index') }}">Tra cứu sách</a></div></div>
    @endforelse
    {{ $borrowings->links() }}
@endif
@endsection
