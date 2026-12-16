@extends('layouts.app')
@section('title', $book->title)
@section('actions')
    @can('manage-library')
        <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Sửa</a>
    @endcan
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Quay lại</a>
@endsection
@section('content')
<div class="row g-3">
    <div class="{{ $details ? 'col-lg-4' : 'col-lg-6' }}"><div class="card"><div class="card-body">
        <dl class="mb-0">
            <dt>Tác giả</dt>
            <dd>@can('admin')<a href="{{ route('authors.show', $book->author) }}">{{ $book->author->name }}</a>@else{{ $book->author->name }}@endcan</dd>
            <dt>Thể loại</dt><dd>{{ $book->category->name }}</dd>
            <dt>ISBN</dt><dd>{{ $book->isbn ?? '—' }}</dd>
            <dt>Nhà xuất bản</dt><dd>{{ $book->publisher ?? '—' }} @if ($book->publish_year)({{ $book->publish_year }})@endif</dd>
            <dt>Số lượng</dt>
            <dd>Tổng {{ $book->quantity }} · Đang mượn {{ $book->borrowedQuantity() }} ·
                <span class="badge text-bg-{{ $book->availableQuantity() > 0 ? 'success' : 'danger' }}">Còn {{ $book->availableQuantity() }}</span></dd>
            <dt>Mô tả</dt><dd class="mb-0">{{ $book->description ?? '—' }}</dd>
        </dl>
    </div></div></div>
    @if ($details)
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <h2 class="h6 mb-3">Lịch sử mượn</h2>
        <table class="table">
            <thead class="table-light"><tr><th>Phiếu</th><th>Độc giả</th><th>Ngày mượn</th><th>Hạn trả</th><th class="text-center">SL</th><th>Ngày trả</th></tr></thead>
            <tbody>
            @forelse ($details as $detail)
                <tr>
                    <td><a href="{{ route('borrowings.show', $detail->borrowing) }}">{{ $detail->borrowing->code }}</a></td>
                    <td>{{ $detail->borrowing->reader->full_name }}</td>
                    <td>{{ $detail->borrowing->borrow_date->format('d/m/Y') }}</td>
                    <td>{{ $detail->borrowing->due_date->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $detail->quantity }}</td>
                    <td>
                        @if ($detail->isReturned())
                            <span class="text-{{ $detail->isLate() ? 'warning-emphasis' : 'success' }}">{{ $detail->return_date->format('d/m/Y') }}</span>
                        @else
                            <span class="badge text-bg-{{ $detail->borrowing->isOverdue() ? 'danger' : 'primary' }}">{{ $detail->borrowing->isOverdue() ? 'Quá hạn' : 'Đang mượn' }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Sách chưa được mượn lần nào.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $details->links() }}
    </div></div></div>
    @endif
</div>
@endsection
