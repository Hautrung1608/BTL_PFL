<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title', 'author_id', 'category_id', 'quantity', 'isbn', 'publisher', 'publish_year', 'description',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'publish_year' => 'integer',
    ];

    /** Sách thuộc về một tác giả (nhiều-một). */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    /** Sách thuộc về một thể loại (nhiều-một). */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Các dòng chi tiết phiếu mượn có sách này. */
    public function borrowingDetails(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    /** Sách - phiếu mượn (nhiều-nhiều qua bảng borrowing_details). */
    public function borrowings(): BelongsToMany
    {
        return $this->belongsToMany(Borrowing::class, 'borrowing_details')
            ->withPivot('id', 'quantity', 'return_date')
            ->withTimestamps();
    }

    /** Thêm cột borrowed_count: số cuốn đang được mượn (chưa trả). */
    public function scopeWithBorrowedCount(Builder $query): Builder
    {
        return $query->withSum(['borrowingDetails as borrowed_count' => fn ($q) => $q->whereNull('return_date')], 'quantity');
    }

    /** Tìm kiếm theo tên sách hoặc tên tác giả. */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (blank($keyword)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
                ->orWhereHas('author', fn (Builder $a) => $a->where('name', 'like', "%{$keyword}%"));
        });
    }

    public function borrowedQuantity(): int
    {
        if (array_key_exists('borrowed_count', $this->attributes)) {
            return (int) $this->attributes['borrowed_count'];
        }

        return (int) $this->borrowingDetails()->whereNull('return_date')->sum('quantity');
    }

    public function availableQuantity(): int
    {
        return max(0, $this->quantity - $this->borrowedQuantity());
    }
}
