<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Patient Model (Main Records Module)
 * Owned by Member 2 — Gerald EJ Gonzalvo.
 */
class Patient extends Model
{
    /** @use HasFactory<\Database\Factories\PatientFactory> */
    use HasFactory;

    public const SEX_OPTIONS = [
        'Male',
        'Female',
        'Prefer not to say',
    ];

    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'sex',
        'contact_number',
        'email',
        'address',
        'emergency_contact_name',
        'emergency_contact_number',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Patient $patient): void {
            if (empty($patient->patient_code)) {
                $nextNumber = ((int) static::max('id')) + 1;
                $code = 'PAT-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

                while (static::where('patient_code', $code)->exists()) {
                    $nextNumber++;
                    $code = 'PAT-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
                }

                $patient->patient_code = $code;
            }
        });
    }

    /**
     * A patient can have many appointments.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? Carbon::parse($this->date_of_birth)->age : null;
    }

    /**
     * Search patients by code, name, contact number, or email using Eloquent.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('patient_code', 'like', "%{$term}%")
                ->orWhere('first_name', 'like', "%{$term}%")
                ->orWhere('last_name', 'like', "%{$term}%")
                ->orWhere('contact_number', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%");
        });
    }

    public function scopeFilterSex(Builder $query, ?string $sex): Builder
    {
        if (! empty($sex) && in_array($sex, self::SEX_OPTIONS, true)) {
            $query->where('sex', $sex);
        }

        return $query;
    }
}
