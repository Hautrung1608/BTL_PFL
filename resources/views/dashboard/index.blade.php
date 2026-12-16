@extends('layouts.app')
@section('title', 'Thống kê tổng quan')
@section('content')
@php
    $cards = [
        ['Tổng số sách', $stats['book_copies'], $stats['book_titles'].' đầu sách', 'bi-journal-bookmark', 'primary', route('books.index')],
        ['Tổng số độc giả', $stats['readers'], 'độc giả đã đăng ký', 'bi-people', 'info', route('readers.index')],
        ['Sách đang được mượn', $stats['borrowing_copies'], $stats['borrowing_count'].' phiếu đang mượn', 'bi-arrow-left-right', 'warning', route('borrowings.index', ['status' => 'borrowing'])],
        ['Phiếu quá hạn', $stats['overdue_count'], 'cần nhắc trả', 'bi-exclamation-triangle', 'danger', route('borrowings.overdue')],
    ];
@endphp
<div class="row g-3 mb-4">
    @foreach ($cards as [$label, $value, $sub, $icon, $color, $link])
        <div class="col-sm-6 col-xl-3">
            <a href="{{ $link }}" class="text-decoration-none text-body">
            <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-{{ $color }}-subtle text-{{ $color }}-emphasis"><i class="bi {{ $icon }}"></i></div>
                <div>
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-3 fw-semibold lh-1 my-1">{{ number_format($value) }}</div>
                    <div class="small text-muted">{{ $sub }}</div>
                </div>
            </div></div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-xl-7"><div class="card h-100"><div class="card-body">
        <h2 class="h6 mb-3"><i class="bi bi-trophy text-warning"></i> Sách được mượn nhiều nhất</h2>
        @php($max = max(1, (int) $topBooks->max('times_borrowed')))
        <table class="table align-middle">
            <thead class="table-light"><tr><th style="width:40px">#</th><th>Tên sách</th><th style="width:40%">Số lượt mượn</th></tr></thead>
            <tbody>
            @forelse ($topBooks->values() as $i => $book)
                <tr>
                    <td class="fw-semibold">{{ $i + 1 }}</td>
                    <td><a href="{{ route('books.show', $book) }}" class="text-decoration-none">{{ $book->title }}</a>
                        <div class="small text-muted">{{ $book->author->name }} · {{ $book->category->name }}</div></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">    
                            <span class="fw-semibold" style="min-width: 2rem">{{ $book->times_borrowed }}</span>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu mượn sách.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div></div>

    <div class="col-xl-5">
        <div class="card mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h2 class="h6 mb-3 text-danger"><i class="bi bi-alarm"></i> Quá hạn lâu nhất</h2>
                <a href="{{ route('borrowings.overdue') }}" class="small">Xem tất cả</a></div>
            <ul class="list-group list-group-flush">
                @forelse ($overdueBorrowings as $borrowing)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span><a href="{{ route('borrowings.show', $borrowing) }}">{{ $borrowing->code }}</a> · {{ $borrowing->reader->full_name }}</span>
                        <span class="badge text-bg-danger">{{ $borrowing->overdueDays() }} ngày</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Không có phiếu quá hạn.</li>
                @endforelse
            </ul>
        </div></div>
        <div class="card"><div class="card-body">
            <div class="d-flex justify-content-between"><h2 class="h6 mb-3"><i class="bi bi-clock-history"></i> Phiếu mượn gần đây</h2>
                <a href="{{ route('borrowings.index') }}" class="small">Xem tất cả</a></div>
            <ul class="list-group list-group-flush">
                @forelse ($recentBorrowings as $borrowing)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span><a href="{{ route('borrowings.show', $borrowing) }}">{{ $borrowing->code }}</a> · {{ $borrowing->reader->full_name }}
                            <span class="small text-muted">({{ $borrowing->totalBooks() }} cuốn)</span></span>
                        @include('partials.borrowing-status')
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Chưa có phiếu mượn.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
</div>
@endsection
