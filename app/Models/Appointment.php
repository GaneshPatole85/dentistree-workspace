<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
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
        
        // Medical Information
        'medical_history',
        'previous_dental_work',
        
        // Additional Information
        'chief_complaint',
        'referral_source',
        'previous_visit',
        
        // Legacy fields
        'message',
        'agreed_to_contact',
        
        // System fields
        'status',
        'confirmed_at',
        'doctor_notes'
    ];

    protected $casts = [
        'confirmed_at' => 'datetime'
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
