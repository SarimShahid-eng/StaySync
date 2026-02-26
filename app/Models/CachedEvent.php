<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CachedEvent extends Model
{
    protected $fillable = [
        'ical_source_id',
        'uid',
        'summary',
        'guest_name',
        'start_date',
        'end_date',
        'description',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function source(): BelongsTo
    {
        return $this->belongsTo(IcalSource::class, 'ical_source_id');
    }

    // Calculate number of nights for this booking
    public function getNightsAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date);
    }
}
