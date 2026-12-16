<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Borrowing extends Model
{
    public const STATUS_BORROWING = 'borrowing';
    public const STATUS_RETURNED = 'returned';

    protected $fillable = ['reader_id', 'borrow_date', 'due_date', 'status', 'note'];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
    ];

    /** Phiếu mượn thuộc về một độc giả. */
    public function reader(): BelongsTo
    {
        return $this->belongsTo(Reader::class);
    }

    /** Các dòng chi tiết của phiếu (một-nhiều). */
    public function details(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    /** Phiếu mượn - sách (nhiều-nhiều qua bảng borrowing_details). */
    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'borrowing_details')
            ->withPivot('id', 'quantity', 'return_date')
            ->withTimestamps();
    }

    public function scopeBorrowing(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_BORROWING);
    }

    public function scopeReturned(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_RETURNED);
    }

    /** Phiếu còn sách chưa trả và đã quá ngày trả dự kiến. */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->borrowing()->whereDate('due_date', '<', today());
    }

    public function getCodeAttribute(): string
    {
        return 'PM'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    /** Cập nhật trạng thái phiếu theo chi tiết: trả hết => returned. */
    public function refreshStatus(): void
    {
        $allReturned = $this->details()->whereNull('return_date')->doesntExist();
        $this->update(['status' => $allReturned ? self::STATUS_RETURNED : self::STATUS_BORROWING]);
    }

    public function isReturned(): bool
    {
        return $this->status === self::STATUS_RETURNED;
    }

    public function isOverdue(): bool
    {
        return ! $this->isReturned() && $this->due_date->lt(today());
    }

    /** Ngày trả cuối cùng (khi đã trả hết). */
    public function lastReturnDate(): ?Carbon
    {
        return $this->isReturned() ? $this->details->max('return_date') : null;
    }

    public function overdueDays(): int
    {
        $end = $this->isReturned() ? $this->lastReturnDate() : today();

        return $end && $end->gt($this->due_date) ? (int) $this->due_date->diffInDays($end) : 0;
    }

    public function totalBooks(): int
    {
        return (int) $this->details->sum('quantity');
    }

    public function returnedBooks(): int
    {
        return (int) $this->details->whereNotNull('return_date')->sum('quantity');
    }

    /** Nhãn trạng thái hiển thị: [text, màu bootstrap]. */
    public function statusBadge(): array
    {
        if ($this->isReturned()) {
            return $this->overdueDays() > 0
                ? ['Đã trả (trễ '.$this->overdueDays().' ngày)', 'warning']
                : ['Đã trả', 'success'];
        }

        $partial = $this->returnedBooks() > 0 ? ' · đã trả '.$this->returnedBooks().'/'.$this->totalBooks() : '';

        return $this->isOverdue()
            ? ['Quá hạn '.$this->overdueDays().' ngày'.$partial, 'danger']
            : ['Đang mượn'.$partial, 'primary'];
    }
}
