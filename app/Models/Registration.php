<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    protected $fillable = [
        'user_id',
        'event_id',
        'registration_code',
        'registration_status',
        'registered_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
    ];

    // Peserta yang mendaftar
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Event yang didaftarkan
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    // Data pembayaran
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    // Tiket peserta
    public function ticket(): HasOne
    {
        return $this->hasOne(Ticket::class);
    }

    // Data kehadiran
    public function attendance(): HasOne
    {
        return $this->hasOne(Attendance::class);
    }
    
    public function ticketType(): BelongsTo
{
    return $this->belongsTo(TicketType::class);
}
}
