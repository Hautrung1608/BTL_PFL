@extends('layouts.app')
@section('title', 'Độc giả: '.$reader->full_name)
@section('actions')
    <a href="{{ route('borrowings.create', ['reader_id' => $reader->id]) }}" class="btn btn-success"><i class="bi bi-journal-plus"></i> Lập phiếu mượn</a>
    <a href="{{ route('readers.edit', $reader) }}" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Sửa</a>
    <a href="{{ route('readers.index') }}" class="btn btn-outline-secondary">Quay lại</a>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><div class="card"><div class="card-body">
        <dl class="mb-0">
            <dt>Mã thẻ</dt><dd><code>{{ $reader->card_number }}</code></dd>
            <dt>Email</dt><dd>{{ $reader->email ?? '—' }}</dd>
            <dt>Điện thoại</dt><dd>{{ $reader->phone ?? '—' }}</dd>
            <dt>Ngày sinh</dt><dd>{{ $reader->date_of_birth?->format('d/m/Y') ?? '—' }}</dd>
            <dt>Địa chỉ</dt><dd class="mb-0">{{ $reader->address ?? '—' }}</dd>
        </dl>
    </div></div></div>
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <h2 class="h6 mb-3">Lịch sử mượn sách</h2>
        <table class="table">
            <thead class="table-light"><tr><th>Phiếu</th><th>Sách</th><th>Ngày mượn</th><th>Hạn trả</th><th>Trạng thái</th></tr></thead>
            <tbody>
            @forelse ($borrowings as $borrowing)
                <tr>
                    <td><a href="{{ route('borrowings.show', $borrowing) }}">{{ $borrowing->code }}</a></td>
                    <td class="small">@foreach ($borrowing->details as $detail){{ $detail->book->title }} (x{{ $detail->quantity }})@if (! $loop->last)<br>@endif @endforeach</td>
                    <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                    <td>{{ $borrowing->due_date->format('d/m/Y') }}</td>
                    <td>@include('partials.borrowing-status')</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Chưa có phiếu mượn.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $borrowings->links() }}
    </div></div></div>
</div>
@endsection
