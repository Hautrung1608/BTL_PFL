<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reader extends Model
{
    protected $fillable = ['full_name', 'email', 'phone', 'card_number', 'address', 'date_of_birth'];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /** Một độc giả có nhiều phiếu mượn (một-nhiều). */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings(): HasMany
    {
        return $this->borrowings()->where('status', Borrowing::STATUS_BORROWING);
    }

    /** Tài khoản đăng nhập của độc giả (nếu có). */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    /** Sinh mã thẻ độc giả tiếp theo: DG0001, DG0002, ... */
    public static function nextCardNumber(): string
    {
        $next = (int) static::max('id') + 1;
        do {
            $code = 'DG'.str_pad((string) $next++, 4, '0', STR_PAD_LEFT);
        } while (static::where('card_number', $code)->exists());

        return $code;
    }
}
