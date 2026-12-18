<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_APPROVED = 'Approved';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';

    public const URGENCY_NORMAL = 'normal';
    public const URGENCY_HIGH = 'high';

    public const BOOKED_VIA_STAFF = 'staff';
    public const BOOKED_VIA_PATIENT_MANUAL = 'patient_manual';
    public const BOOKED_VIA_PATIENT_AI = 'patient_ai';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    public const DOCTORS = [
        'Dr. Miguel Antonio Santos (General Medicine)',
        'Dr. Camille Rose Reyes (General Medicine)',
        'Dr. Rafael Jose Mendoza (Internal Medicine)',
        'Dr. Patricia Mae Lim (Internal Medicine)',
        'Dr. Angela Mae Bautista (OB-GYN)',
    ];

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'doctor_name',
        'reason_for_visit',
        'status',
        'urgency',
        'booked_via',
        'notes',
        'ai_prompt',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment): void {
            if (empty($appointment->appointment_code)) {
                $nextNumber = ((int) static::max('id')) + 1;
                $code = 'APT-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

                while (static::where('appointment_code', $code)->exists()) {
                    $nextNumber++;
                    $code = 'APT-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
                }

                $appointment->appointment_code = $code;
            }

            if (empty($appointment->status)) {
                $appointment->status = self::STATUS_PENDING;
            }

            if (empty($appointment->urgency)) {
                $appointment->urgency = self::URGENCY_NORMAL;
            }

            if (empty($appointment->booked_via)) {
                $appointment->booked_via = self::BOOKED_VIA_STAFF;
            }

            if (empty($appointment->doctor_id) && ! empty($appointment->doctor_name)) {
                $matched = Doctor::where('display_name', $appointment->doctor_name)
                    ->orWhere('name', $appointment->doctor_name)
                    ->first();
                if ($matched) {
                    $appointment->doctor_id = $matched->id;
                }
            } elseif (! empty($appointment->doctor_id) && empty($appointment->doctor_name)) {
                $matched = Doctor::find($appointment->doctor_id);
                if ($matched) {
                    $appointment->doctor_name = $matched->display_name;
                }
            }
        });
    }

    public function setAppointmentTimeAttribute(string $value): void
    {
        $trimmed = trim($value);
        $this->attributes['appointment_time'] = strlen($trimmed) === 5 ? "{$trimmed}:00" : $trimmed;
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function isUrgent(): bool
    {
        return $this->urgency === self::URGENCY_HIGH;
    }

    public function isAiBooked(): bool
    {
        return $this->booked_via === self::BOOKED_VIA_PATIENT_AI;
    }

    public function getBookedViaLabelAttribute(): string
    {
        return match ($this->booked_via) {
            self::BOOKED_VIA_PATIENT_AI => 'AI Assistant',
            self::BOOKED_VIA_PATIENT_MANUAL => 'Patient Portal',
            default => 'Clinic Staff',
        };
    }

    public function getFormattedTimeAttribute(): string
    {
        if (empty($this->appointment_time)) {
            return '—';
        }

        return Carbon::parse($this->appointment_time)->format('g:i A');
    }

    public function getInputTimeAttribute(): string
    {
        return $this->appointment_time ? substr($this->appointment_time, 0, 5) : '';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'status-pending',
            self::STATUS_APPROVED => 'status-approved',
            self::STATUS_COMPLETED => 'status-completed',
            self::STATUS_CANCELLED => 'status-cancelled',
            default => 'status-default',
        };
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('appointment_code', 'like', "%{$term}%")
                ->orWhere('doctor_name', 'like', "%{$term}%")
                ->orWhere('reason_for_visit', 'like', "%{$term}%")
                ->orWhereHas('patient', function (Builder $patientQuery) use ($term) {
                    $patientQuery->where('first_name', 'like', "%{$term}%")
                        ->orWhere('last_name', 'like', "%{$term}%")
                        ->orWhere('patient_code', 'like', "%{$term}%");
                });
        });
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (! empty($status) && in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        return $query;
    }

    public function scopeOnDate(Builder $query, ?string $date): Builder
    {
        if (! empty($date)) {
            $query->whereDate('appointment_date', $date);
        }

        return $query;
    }
}
