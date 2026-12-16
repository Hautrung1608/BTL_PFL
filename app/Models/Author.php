<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    protected $fillable = ['name', 'email', 'nationality', 'biography'];

    /** Một tác giả có nhiều sách (một-nhiều). */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
