<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    /** Một thể loại có nhiều sách (một-nhiều). */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
