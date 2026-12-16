<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'registration_start',
        'registration_end',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'price',
        'quota',
        'poster',
        'organizer',
        'status',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    // Panitia yang ditugaskan pada event
    public function committees(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'event_committees',
            'event_id',
            'user_id'
        )->withPivot([
            'position',
            'assigned_at',
            'description',
        ])->withTimestamps();
    }
}
