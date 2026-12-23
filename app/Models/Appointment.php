<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Appointment extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            if (empty($appointment->action_token)) {
                $appointment->action_token = Str::random(64);
            }
        });
    }
    protected $fillable = [
        // Personal Information
        'first_name',
        'last_name',
        'email',
        'phone',
        'age',
        'gender',

        // Appointment Details
        'preferred_time_slot',
        'preferred_date',
        'appointment_type',
        'urgency',

        // Additional Information
        'message',
        'agreed_to_contact',

        // System fields
        'status',
        'action_token',
        'confirmed_at',
        'cancelled_at',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'agreed_to_contact' => 'boolean',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isConfirmed()
    {
        return $this->status === 'confirmed';
    }

    public function isCancelled()
    {
        return $this->status === 'cancelled';
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'confirmed' => '<span class="badge badge-success">Confirmed</span>',
            'cancelled' => '<span class="badge badge-danger">Cancelled</span>',
            default => '<span class="badge badge-secondary">Unknown</span>'
        };
    }
}
