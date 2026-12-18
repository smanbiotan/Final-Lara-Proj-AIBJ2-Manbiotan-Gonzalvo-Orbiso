<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory;

    public const DAYS_OF_WEEK = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        0 => 'Sunday',
    ];

    protected $fillable = [
        'name',
        'specialty',
        'display_name',
        'slot_duration_minutes',
        'is_active',
        'bio',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'slot_duration_minutes' => 'integer',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function unavailabilities(): HasMany
    {
        return $this->hasMany(DoctorUnavailability::class)->orderBy('unavailable_date');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public static function dayName(int $dayOfWeek): string
    {
        return self::DAYS_OF_WEEK[$dayOfWeek] ?? 'Unknown';
    }
}
