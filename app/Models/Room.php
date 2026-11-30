<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'name', 'slug', 'code', 'category', 'building', 'location_detail', 'managing_unit',
        'capacity', 'minimum_participants', 'maximum_duration_minutes', 'operating_hours',
        'description', 'facilities', 'booking_policy', 'general_rules', 'minimum_notice_hours',
        'source_url', 'external_source', 'external_id', 'source_synced_at', 'is_bookable', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'is_bookable' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'source_synced_at' => 'datetime',
        ];
    }

    public function availabilitySnapshots(): HasMany
    {
        return $this->hasMany(RoomAvailabilitySnapshot::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getCapacityLabelAttribute(): string
    {
        return $this->capacity ? number_format($this->capacity, 0, ',', '.').' orang' : 'Konfirmasi pengelola';
    }
}
