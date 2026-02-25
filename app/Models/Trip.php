<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = [
        'driver_id',
        'from_city',
        'to_city',
        'departure_time',
        'seats_total',
        'seats_available',
        'price_per_seat',
        'distance_km',
        'toll_cost',
        'detour_minutes',
        'allow_luggage',
        'women_only',
        'smoking_allowed',
        'pet_allowed',
        'notes',
        'status',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'allow_luggage' => 'boolean',
        'women_only' => 'boolean',
        'smoking_allowed' => 'boolean',
        'pet_allowed' => 'boolean',
        'price_per_seat' => 'decimal:2',
        'toll_cost' => 'decimal:2',
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function acceptedBookings(): HasMany
    {
        return $this->hasMany(Booking::class)->where('status', 'accepted');
    }

    public function pendingBookings(): HasMany
    {
        return $this->hasMany(Booking::class)->where('status', 'pending');
    }
}
