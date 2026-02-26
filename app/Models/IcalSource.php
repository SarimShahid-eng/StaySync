<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IcalSource extends Model
{
    protected $fillable = [
        'name',
        'platform',
        'unit_name',
        'ical_url',
        'color',
        'is_active',
        'last_synced_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(CachedEvent::class);
    }

    // Returns emoji icon for the platform
    public function getPlatformIconAttribute(): string
    {
        return match($this->platform) {
            'airbnb'  => '🏠',
            'vrbo'    => '🏡',
            'booking' => '🏨',
            default   => '📅',
        };
    }

    // Returns human-readable platform label
    public function getPlatformLabelAttribute(): string
    {
        return match($this->platform) {
            'airbnb'  => 'Airbnb',
            'vrbo'    => 'VRBO',
            'booking' => 'Booking.com',
            default   => 'Other',
        };
    }
}
