<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'mobile_number',
        'password',
        'role',
        'account_status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'account_status' => 'string',
        ];
    }

    // Event yang ditangani sebagai panitia
    public function committeeEvents(): BelongsToMany
    {
        return $this->belongsToMany(
            Event::class,
            'event_committees',
            'user_id',
            'event_id'
        )->withPivot([
            'position',
            'assigned_at',
            'description',
        ])->withTimestamps();
    }

    // Pendaftaran yang dilakukan peserta
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    // Kehadiran yang diperiksa panitia
    public function checkedAttendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'checked_in_by');
    }
}
