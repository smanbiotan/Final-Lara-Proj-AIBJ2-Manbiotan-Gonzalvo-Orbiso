<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Appointment Model (Transaction Module)
 * Owned by Member 3 — Anthony Josh Orbiso.
 */
class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_APPROVED = 'Approved';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    /**
     * Predefined clinic providers for consistent selection without a separate Doctor CRUD module.
     */
    public const DOCTORS = [
        'Dr. Maria Elena Santos (General Medicine)',
        'Dr. Jose Rafael Villanueva (Internal Medicine)',
        'Dr. Clarissa Mendoza (Pediatrics)',
        'Dr. Ramon Alfonso Cruz (Family Medicine)',
        'Dr. Angela Mae Bautista (OB-GYN)',
    ];

    protected $fillable = [
        'patient_id',
        'appointment_date',
        'appointment_time',
        'doctor_name',
        'reason_for_visit',
        'status',
        'notes',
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
        });
    }

    /**
     * Normalize appointment_time to HH:MM:00 for cross-database (MySQL/MariaDB/SQLite) consistency.
     */
    public function setAppointmentTimeAttribute(string $value): void
    {
        $trimmed = trim($value);
        $this->attributes['appointment_time'] = strlen($trimmed) === 5 ? "{$trimmed}:00" : $trimmed;
    }

    /**
     * An appointment belongs to a patient.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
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
