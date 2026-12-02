<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'category',
        'genre_label',
        'description',
        'rating',
        'rating_count',
        'type',
        'location',
        'file_format',
        'pages',
        'stock',
        'cover',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}