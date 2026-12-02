<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Loan extends Model
{
    public const FINE_PER_DAY = 1000; // denda per hari terlambat (ubah sesuai kebijakan)

    protected $fillable = [
        'user_id',
        'book_id',
        'borrowed_at',
        'due_date',
        'returned_at',
        'current_page',
        'status',
        'renew_count',
    ];

    protected $casts = [
        'borrowed_at' => 'date',
        'due_date' => 'date',
        'returned_at' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Jumlah hari terlambat (0 jika belum lewat tenggat)
    public function getLateDaysAttribute(): int
    {
        $end = $this->returned_at ? Carbon::parse($this->returned_at) : now()->startOfDay();

        return max(0, (int) Carbon::parse($this->due_date)->diffInDays($end, false));
    }

    public function getFineAttribute(): int
    {
        return $this->late_days * self::FINE_PER_DAY;
    }
}