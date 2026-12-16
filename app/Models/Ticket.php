<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'registration_id',
        'ticket_code',
        'qr_code',
        'ticket_status',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    // Pendaftaran pemilik tiket
    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }
}
