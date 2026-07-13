<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'booking_reference',
        'user_id',
        'trainer_id',
        'session_date',
        'time_slot',
        'session_type',
        'session_notes',
        'status',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function isConducted(): bool
    {
        return $this->status === 'conducted';
    }
}
