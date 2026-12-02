<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingSession extends Model
{
    protected $fillable = [
        'user_id',
        'loan_id',
        'start_page',
        'accumulated_seconds',
        'resumed_at',
        'ended_at',
        'status',
        'ambient',
        'volume',
        'xp_earned', 'stars_earned',
    ];

    protected $casts = [
        'resumed_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    // Total detik membaca (termasuk yang sedang berjalan)
    public function getElapsedAttribute(): int
    {
        $seconds = $this->accumulated_seconds;

        if ($this->status === 'berjalan' && $this->resumed_at) {
            $seconds += max(0, now()->timestamp - $this->resumed_at->timestamp);
        }

        return $seconds;
    }
}