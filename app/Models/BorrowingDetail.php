<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowingDetail extends Model
{
    protected $fillable = ['borrowing_id', 'book_id', 'quantity', 'return_date'];

    protected $casts = [
        'quantity' => 'integer',
        'return_date' => 'date',
    ];

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function isReturned(): bool
    {
        return $this->return_date !== null;
    }

    /** Trả trễ so với ngày trả dự kiến của phiếu. */
    public function isLate(): bool
    {
        return $this->isReturned() && $this->return_date->gt($this->borrowing->due_date);
    }
}
