@extends('layouts.app')
@section('title', 'Phiếu mượn '.$borrowing->code)
@section('actions')
    <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Sửa / Gia hạn</a>
    @include('partials.delete-button', ['action' => route('borrowings.destroy', $borrowing), 'confirm' => 'Xóa phiếu mượn này?', 'label' => 'Xóa'])
    <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Quay lại</a>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body">
            <dl class="mb-0">
                <dt>Trạng thái</dt><dd>@include('partials.borrowing-status')</dd>
                <dt>Độc giả</dt><dd><a href="{{ route('readers.show', $borrowing->reader) }}">{{ $borrowing->reader->full_name }}</a> <code>{{ $borrowing->reader->card_number }}</code></dd>
                <dt>Ngày mượn</dt><dd>{{ $borrowing->borrow_date->format('d/m/Y') }}</dd>
                <dt>Ngày trả dự kiến</dt><dd>{{ $borrowing->due_date->format('d/m/Y') }}</dd>
                <dt>Ghi chú</dt><dd class="mb-0">{{ $borrowing->note ?? '—' }}</dd>
            </dl>
        </div></div>

        @unless ($borrowing->isReturned())
        <div class="card"><div class="card-body">
            <h2 class="h6">Trả toàn bộ sách còn lại</h2>
            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST">
                @csrf @method('PATCH')
                <label class="form-label">Ngày trả</label>
                <input type="date" name="return_date" value="{{ today()->toDateString() }}" class="form-control mb-2" required>
                <button class="btn btn-success w-100"><i class="bi bi-box-arrow-in-down"></i> Xác nhận trả tất cả</button>
            </form>
        </div></div>
        @endunless
    </div>
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <h2 class="h6 mb-3">Chi tiết phiếu mượn (đã trả {{ $borrowing->returnedBooks() }}/{{ $borrowing->totalBooks() }} cuốn)</h2>
        <table class="table">
            <thead class="table-light"><tr><th>#</th><th>Tên sách</th><th>Tác giả</th><th class="text-center">SL</th><th>Ngày trả</th><th class="text-end">Cập nhật trả sách</th></tr></thead>
            <tbody>
            @foreach ($borrowing->details as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><a href="{{ route('books.show', $detail->book) }}">{{ $detail->book->title }}</a></td>
                    <td>{{ $detail->book->author->name }}</td>
                    <td class="text-center">{{ $detail->quantity }}</td>
                    <td>
                        @if ($detail->isReturned())
                            <span class="badge text-bg-{{ $detail->isLate() ? 'warning' : 'success' }}">{{ $detail->return_date->format('d/m/Y') }}{{ $detail->isLate() ? ' (trễ)' : '' }}</span>
                        @else
                            <span class="badge text-bg-{{ $borrowing->isOverdue() ? 'danger' : 'secondary' }}">Chưa trả</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if ($detail->isReturned())
                            <form action="{{ route('borrowing-details.undo', $detail) }}" method="POST" class="d-inline" onsubmit="return confirm('Hoàn tác trả sách này?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-secondary" title="Hoàn tác"><i class="bi bi-arrow-counterclockwise"></i></button>
                            </form>
                        @else
                            <form action="{{ route('borrowing-details.return', $detail) }}" method="POST" class="d-inline-flex gap-1">
                                @csrf @method('PATCH')
                                <input type="date" name="return_date" value="{{ today()->toDateString() }}" class="form-control form-control-sm" style="width: 140px" required>
                                <button class="btn btn-sm btn-success text-nowrap"><i class="bi bi-check-lg"></i> Trả</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div></div></div>
</div>
@endsection
