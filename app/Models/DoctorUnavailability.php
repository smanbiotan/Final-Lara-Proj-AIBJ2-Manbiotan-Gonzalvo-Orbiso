<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorUnavailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'unavailable_date',
        'start_time',
        'end_time',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'unavailable_date' => 'date',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function isFullDay(): bool
    {
        return empty($this->start_time) || empty($this->end_time);
    }

    public function getFormattedWindowAttribute(): string
    {
        if ($this->isFullDay()) {
            return 'Full Day Unavailable';
        }

        return Carbon::parse($this->start_time)->format('g:i A')
            . ' – '
            . Carbon::parse($this->end_time)->format('g:i A');
    }
}
