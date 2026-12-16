@extends('layouts.app')
@section('title', 'Sửa phiếu mượn '.$borrowing->code)
@section('content')
<div class="card" style="max-width: 720px"><div class="card-body">
    <p class="mb-3">Độc giả: <strong>{{ $borrowing->reader->full_name }}</strong> · Sách:
        {{ $borrowing->details->map(fn ($d) => $d->book->title.' x'.$d->quantity)->join(', ') }}</p>
    <form method="POST" action="{{ route('borrowings.update', $borrowing) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Ngày mượn</label>
                <input type="date" name="borrow_date" value="{{ old('borrow_date', $borrowing->borrow_date->toDateString()) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Ngày trả dự kiến (gia hạn)</label>
                <input type="date" name="due_date" value="{{ old('due_date', $borrowing->due_date->toDateString()) }}" class="form-control @error('due_date') is-invalid @enderror" required>
                @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Ghi chú</label>
            <textarea name="note" rows="2" class="form-control">{{ old('note', $borrowing->note) }}</textarea>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
        <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-outline-secondary">Hủy</a>
    </form>
</div></div>
@endsection
