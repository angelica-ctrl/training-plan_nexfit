<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trainer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'specialization',
        'experience_years',
        'bio',
        'rating',
        'total_clients',
        'color',
        'certifications',
        'available_slots',
    ];

    protected $casts = [
        'certifications' => 'array',
        'available_slots' => 'array',
        'rating' => 'float',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function trainingPlans(): HasMany
    {
        return $this->hasMany(TrainingPlan::class);
    }

    public function upcomingBookingsCount(): int
    {
        return $this->bookings()
            ->where('session_date', '>=', now()->toDateString())
            ->where('status', '!=', 'cancelled')
            ->count();
    }
}
