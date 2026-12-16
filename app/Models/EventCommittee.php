<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventCommittee extends Model
{
    protected $fillable = [
        'event_id',
        'user_id',
        'position',
    ];

    // Event yang ditangani
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Akun panitia
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
