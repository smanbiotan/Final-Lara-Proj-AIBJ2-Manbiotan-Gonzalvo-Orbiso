<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function getStartInputAttribute(): string
    {
        return $this->start_time ? substr($this->start_time, 0, 5) : '08:00';
    }

    public function getEndInputAttribute(): string
    {
        return $this->end_time ? substr($this->end_time, 0, 5) : '17:00';
    }

    public function getFormattedRangeAttribute(): string
    {
        if (! $this->is_available) {
            return 'Day Off';
        }

        return Carbon::parse($this->start_time)->format('g:i A')
            . ' – '
            . Carbon::parse($this->end_time)->format('g:i A');
    }
}
