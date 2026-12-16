@extends('layouts.app')
@section('title', 'Lập phiếu mượn')
@section('content')
@php
    $items = old('items', [['book_id' => '', 'quantity' => 1]]);
@endphp
<form method="POST" action="{{ route('borrowings.store') }}">
@csrf
<div class="row g-3">
    <div class="col-lg-4"><div class="card"><div class="card-body">
        <h2 class="h6 mb-3">Thông tin phiếu</h2>
        <div class="mb-3">
            <label class="form-label">Độc giả <span class="text-danger">*</span></label>
            <select name="reader_id" class="form-select @error('reader_id') is-invalid @enderror" required>
                <option value="">— Chọn độc giả —</option>
                @foreach ($readers as $reader)
                    <option value="{{ $reader->id }}" @selected(old('reader_id', $selectedReader) == $reader->id)>{{ $reader->card_number }} - {{ $reader->full_name }}</option>
                @endforeach
            </select>
            @error('reader_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Ngày mượn <span class="text-danger">*</span></label>
            <input type="date" id="borrow_date" name="borrow_date" value="{{ old('borrow_date', today()->toDateString()) }}" class="form-control @error('borrow_date') is-invalid @enderror" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ngày trả dự kiến <span class="text-danger">*</span></label>
            <input type="date" id="due_date" name="due_date" value="{{ old('due_date', today()->addDays(14)->toDateString()) }}" class="form-control @error('due_date') is-invalid @enderror" required>
            @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="mt-1">
                @foreach ([7, 14, 30] as $d)
                    <button type="button" class="btn btn-sm btn-outline-secondary js-due" data-days="{{ $d }}">+{{ $d }} ngày</button>
                @endforeach
            </div>
        </div>
        <div class="mb-0">
            <label class="form-label">Ghi chú</label>
            <textarea name="note" rows="2" class="form-control">{{ old('note') }}</textarea>
        </div>
    </div></div></div>

    <div class="col-lg-8"><div class="card"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 mb-0">Chi tiết phiếu mượn</h2>
            <button type="button" id="add-row" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus"></i> Thêm sách</button>
        </div>
        <table class="table">
            <thead class="table-light"><tr><th>Sách</th><th style="width:120px">Số lượng</th><th style="width:50px"></th></tr></thead>
            <tbody id="items">
            @foreach ($items as $i => $item)
                <tr>
                    <td>
                        <select name="items[{{ $i }}][book_id]" class="form-select @error("items.$i.book_id") is-invalid @enderror" required>
                            <option value="">— Chọn sách —</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" @selected(($item['book_id'] ?? '') == $book->id) @disabled($book->availableQuantity() < 1)>
                                    {{ $book->title }} — {{ $book->author->name }} (còn {{ $book->availableQuantity() }})
                                </option>
                            @endforeach
                        </select>
                        @error("items.$i.book_id")<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </td>
                    <td>
                        <input type="number" min="1" name="items[{{ $i }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" class="form-control @error("items.$i.quantity") is-invalid @enderror" required>
                        @error("items.$i.quantity")<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </td>
                    <td><button type="button" class="btn btn-sm btn-outline-danger js-remove"><i class="bi bi-x-lg"></i></button></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Lập phiếu</button>
        <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </div></div></div>
</div>
</form>
@endsection

@push('scripts')
<script>
    const tbody = document.getElementById('items');
    let index = {{ count($items) }};

    document.getElementById('add-row').addEventListener('click', () => {
        const row = tbody.rows[0].cloneNode(true);
        row.querySelectorAll('select, input').forEach(el => {
            el.name = el.name.replace(/items\[\d+\]/, `items[${index}]`);
            el.classList.remove('is-invalid');
            el.value = el.tagName === 'INPUT' ? 1 : '';
        });
        row.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
        tbody.appendChild(row);
        index++;
    });

    tbody.addEventListener('click', e => {
        const btn = e.target.closest('.js-remove');
        if (btn && tbody.rows.length > 1) btn.closest('tr').remove();
    });

    document.querySelectorAll('.js-due').forEach(btn => btn.addEventListener('click', () => {
        const d = new Date(document.getElementById('borrow_date').value || Date.now());
        d.setDate(d.getDate() + parseInt(btn.dataset.days));
        document.getElementById('due_date').value = d.toISOString().slice(0, 10);
    }));
</script>
@endpush
