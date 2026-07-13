<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'fitness_level',
        'exercise_experience',
        'special_populations',
        'goals',
        'schedule_preference',
        'medical_conditions',
        'profile_data',
    ];

    protected $casts = [
        'special_populations' => 'array',
        'goals' => 'array',
        'schedule_preference' => 'array',
        'profile_data' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
