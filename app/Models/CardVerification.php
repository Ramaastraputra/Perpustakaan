<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardVerification extends Model
{
    protected $fillable = ['staff_id', 'member_id', 'result'];

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }
}