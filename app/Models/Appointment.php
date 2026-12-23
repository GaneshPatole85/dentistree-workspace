<?php

namespace App\Models;

use App\Support\PhoneFormatter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Appointment extends Model
{
    public const HAPPY_PATIENTS_CACHE_KEY = 'clinic.happy_patients_count';

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            if (empty($appointment->action_token)) {
                $appointment->action_token = Str::random(64);
            }
        });

        static::saved(function () {
            static::clearHappyPatientsCache();
        });

        static::deleted(function () {
            static::clearHappyPatientsCache();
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
        'visit_token',
        'undo_token',
        'confirmed_at',
        'cancelled_at',
        'visited_at',
        'completed_at',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'agreed_to_contact' => 'boolean',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'visited_at' => 'datetime',
        'completed_at' => 'datetime',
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

    public function isCompleted(): bool
    {
        return $this->status === 'completed' && $this->completed_at !== null;
    }

    public function isVisited(): bool
    {
        return $this->isCompleted();
    }

    public function isOnOrAfterAppointmentDateIst(): bool
    {
        $todayIst = Carbon::today('Asia/Kolkata');

        if ($this->preferred_date !== null) {
            $appointmentDateIst = Carbon::parse($this->preferred_date->format('Y-m-d'), 'Asia/Kolkata')->startOfDay();
            return !$todayIst->lt($appointmentDateIst);
        }

        if ($this->created_at !== null) {
            $createdDateIst = $this->created_at->copy()->timezone('Asia/Kolkata')->startOfDay();
            return !$todayIst->lt($createdDateIst);
        }

        return true;
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed')->whereNotNull('completed_at');
    }

    public static function clearHappyPatientsCache(): void
    {
        try {
            Cache::forget(self::HAPPY_PATIENTS_CACHE_KEY);
        } catch (\Throwable $e) {
            // Ignore cache backend failures so appointment mutations never fail.
        }
    }

    public static function normalizedPatientKey(?string $phone, ?string $firstName, ?string $lastName = ''): string
    {
        $normalizedPhone = PhoneFormatter::normalize($phone);
        $rawName = trim((string) $firstName . ' ' . (string) $lastName);
        $normalizedName = mb_strtolower((string) preg_replace('/\s+/', ' ', $rawName));

        return $normalizedPhone . '|' . $normalizedName;
    }

    public static function happyPatientsCount(): int
    {
        $base = max(0, (int) config('notification.clinic.patient_count_base', 0));

        try {
            $uniqueCompleted = (int) Cache::remember(
                self::HAPPY_PATIENTS_CACHE_KEY,
                now()->addMinutes(60),
                function () {
                    if (!Schema::hasTable('appointments') || !Schema::hasColumn('appointments', 'completed_at')) {
                        return 0;
                    }

                    return static::completed()
                        ->get(['phone', 'first_name', 'last_name'])
                        ->map(fn (Appointment $a) => static::normalizedPatientKey($a->phone, $a->first_name, $a->last_name))
                        ->filter(fn (string $key) => $key !== '|')
                        ->unique()
                        ->count();
                }
            );

            return $base + $uniqueCompleted;
        } catch (\Throwable $e) {
            return $base;
        }
    }

    public static function visitedPatientCount(): int
    {
        return static::happyPatientsCount();
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'confirmed' => '<span class="badge badge-success">Confirmed</span>',
            'completed' => '<span class="badge badge-primary">Completed</span>',
            'no_show' => '<span class="badge badge-secondary">No Show</span>',
            'cancelled' => '<span class="badge badge-danger">Cancelled</span>',
            default => '<span class="badge badge-secondary">Unknown</span>'
        };
    }
}
