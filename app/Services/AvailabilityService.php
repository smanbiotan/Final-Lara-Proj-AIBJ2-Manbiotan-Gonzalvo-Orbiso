<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AvailabilityService
{
    public function isSlotAvailable(
        Doctor $doctor,
        string $date,
        string $time,
        ?int $ignoreAppointmentId = null
    ): array {
        if (! $doctor->is_active) {
            return [
                'available' => false,
                'reason' => "{$doctor->name} is currently not accepting appointments.",
            ];
        }

        $dateObj = Carbon::parse($date)->startOfDay();
        if ($dateObj->lt(Carbon::today())) {
            return [
                'available' => false,
                'reason' => 'Appointments cannot be scheduled in the past.',
            ];
        }

        $normalizedShort = substr(trim($time), 0, 5);
        $normalizedFull = $normalizedShort . ':00';
        $slotStart = Carbon::parse($dateObj->toDateString() . ' ' . $normalizedShort);
        $duration = max(15, (int) ($doctor->slot_duration_minutes ?: 30));
        $slotEnd = $slotStart->copy()->addMinutes($duration);

        if ($dateObj->isToday() && $slotStart->lte(Carbon::now())) {
            return [
                'available' => false,
                'reason' => 'That time slot has already passed for today.',
            ];
        }

        // LAYER 1: Weekly Recurring Schedule
        $dayOfWeek = $dateObj->dayOfWeek;
        $schedule = $doctor->schedules()->where('day_of_week', $dayOfWeek)->first();

        if (! $schedule || ! $schedule->is_available) {
            $dayLabel = Doctor::dayName($dayOfWeek);

            return [
                'available' => false,
                'reason' => "{$doctor->name} is off duty on {$dayLabel}s.",
            ];
        }

        $dutyStart = Carbon::parse($dateObj->toDateString() . ' ' . substr($schedule->start_time, 0, 5));
        $dutyEnd = Carbon::parse($dateObj->toDateString() . ' ' . substr($schedule->end_time, 0, 5));

        if ($slotStart->lt($dutyStart) || $slotEnd->gt($dutyEnd)) {
            return [
                'available' => false,
                'reason' => "{$doctor->name} is only on duty from {$dutyStart->format('g:i A')} to {$dutyEnd->format('g:i A')} on " . Doctor::dayName($dayOfWeek) . 's.',
            ];
        }

        // LAYER 2: Specific Leave / Unavailability Overrides
        $unavailabilities = $doctor->unavailabilities()
            ->whereDate('unavailable_date', $dateObj->toDateString())
            ->get();

        foreach ($unavailabilities as $block) {
            if ($block->isFullDay()) {
                $reason = $block->reason ? " ({$block->reason})" : '';

                return [
                    'available' => false,
                    'reason' => "{$doctor->name} is unavailable on {$dateObj->format('M d, Y')}{$reason}.",
                ];
            }

            $blockStart = Carbon::parse($dateObj->toDateString() . ' ' . substr($block->start_time, 0, 5));
            $blockEnd = Carbon::parse($dateObj->toDateString() . ' ' . substr($block->end_time, 0, 5));

            if ($slotStart->lt($blockEnd) && $slotEnd->gt($blockStart)) {
                $reason = $block->reason ? " ({$block->reason})" : '';

                return [
                    'available' => false,
                    'reason' => "{$doctor->name} is blocked from {$blockStart->format('g:i A')} to {$blockEnd->format('g:i A')} on {$dateObj->format('M d, Y')}{$reason}.",
                ];
            }
        }

        // LAYER 3: Existing Active Appointments
        $conflictExists = Appointment::where(function ($query) use ($doctor) {
            $query->where('doctor_id', $doctor->id)
                ->orWhere('doctor_name', $doctor->display_name)
                ->orWhere('doctor_name', $doctor->name);
        })
            ->whereDate('appointment_date', $dateObj->toDateString())
            ->where('appointment_time', $normalizedFull)
            ->where('status', '!=', Appointment::STATUS_CANCELLED)
            ->when($ignoreAppointmentId, fn ($q) => $q->where('id', '!=', $ignoreAppointmentId))
            ->exists();

        if ($conflictExists) {
            return [
                'available' => false,
                'reason' => "{$doctor->name} already has a booked appointment at {$slotStart->format('g:i A')} on {$dateObj->format('M d, Y')}.",
            ];
        }

        return [
            'available' => true,
            'reason' => null,
        ];
    }

    public function getAvailableSlots(Doctor $doctor, string $date): array
    {
        $dateObj = Carbon::parse($date)->startOfDay();
        $dayOfWeek = $dateObj->dayOfWeek;
        $dayName = Doctor::dayName($dayOfWeek);
        $duration = max(15, (int) ($doctor->slot_duration_minutes ?: 30));

        $schedule = $doctor->schedules()->where('day_of_week', $dayOfWeek)->first();

        if (! $doctor->is_active || ! $schedule || ! $schedule->is_available) {
            return [
                'date' => $dateObj->toDateString(),
                'date_label' => $dateObj->format('D, M d, Y'),
                'day_name' => $dayName,
                'doctor' => [
                    'id' => $doctor->id,
                    'name' => $doctor->name,
                    'display_name' => $doctor->display_name,
                    'specialty' => $doctor->specialty,
                ],
                'is_working_day' => false,
                'block_reason' => "{$doctor->name} is not scheduled on {$dayName}s.",
                'slots' => [],
            ];
        }

        $unavailabilities = $doctor->unavailabilities()
            ->whereDate('unavailable_date', $dateObj->toDateString())
            ->get();

        foreach ($unavailabilities as $block) {
            if ($block->isFullDay()) {
                $reasonText = $block->reason ? " — {$block->reason}" : '';

                return [
                    'date' => $dateObj->toDateString(),
                    'date_label' => $dateObj->format('D, M d, Y'),
                    'day_name' => $dayName,
                    'doctor' => [
                        'id' => $doctor->id,
                        'name' => $doctor->name,
                        'display_name' => $doctor->display_name,
                        'specialty' => $doctor->specialty,
                    ],
                    'is_working_day' => false,
                    'block_reason' => "Doctor unavailable all day on {$dateObj->format('M d, Y')}{$reasonText}.",
                    'slots' => [],
                ];
            }
        }

        $bookedTimes = Appointment::where(function ($query) use ($doctor) {
            $query->where('doctor_id', $doctor->id)
                ->orWhere('doctor_name', $doctor->display_name)
                ->orWhere('doctor_name', $doctor->name);
        })
            ->whereDate('appointment_date', $dateObj->toDateString())
            ->where('status', '!=', Appointment::STATUS_CANCELLED)
            ->pluck('appointment_time')
            ->map(fn ($t) => substr((string) $t, 0, 5))
            ->flip()
            ->all();

        $cursor = Carbon::parse($dateObj->toDateString() . ' ' . substr($schedule->start_time, 0, 5));
        $dutyEnd = Carbon::parse($dateObj->toDateString() . ' ' . substr($schedule->end_time, 0, 5));
        $now = Carbon::now();
        $isToday = $dateObj->isToday();
        $isPastDate = $dateObj->lt(Carbon::today());

        $slots = [];
        while ($cursor->copy()->addMinutes($duration)->lte($dutyEnd)) {
            $timeKey = $cursor->format('H:i');
            $slotEnd = $cursor->copy()->addMinutes($duration);
            $available = true;
            $reason = null;

            if ($isPastDate || ($isToday && $cursor->lte($now))) {
                $available = false;
                $reason = 'Past';
            } elseif (isset($bookedTimes[$timeKey])) {
                $available = false;
                $reason = 'Booked';
            } else {
                foreach ($unavailabilities as $block) {
                    if (! $block->isFullDay()) {
                        $bStart = Carbon::parse($dateObj->toDateString() . ' ' . substr($block->start_time, 0, 5));
                        $bEnd = Carbon::parse($dateObj->toDateString() . ' ' . substr($block->end_time, 0, 5));
                        if ($cursor->lt($bEnd) && $slotEnd->gt($bStart)) {
                            $available = false;
                            $reason = $block->reason ?: 'Unavailable';
                            break;
                        }
                    }
                }
            }

            $slots[] = [
                'time' => $timeKey,
                'label' => $cursor->format('g:i A'),
                'available' => $available,
                'reason' => $reason,
            ];

            $cursor->addMinutes($duration);
        }

        return [
            'date' => $dateObj->toDateString(),
            'date_label' => $dateObj->format('D, M d, Y'),
            'day_name' => $dayName,
            'doctor' => [
                'id' => $doctor->id,
                'name' => $doctor->name,
                'display_name' => $doctor->display_name,
                'specialty' => $doctor->specialty,
            ],
            'is_working_day' => true,
            'block_reason' => null,
            'slots' => $slots,
        ];
    }

    public function suggestAlternatives(
        Doctor $doctor,
        string $preferredDate,
        ?string $preferredTime = null,
        int $limit = 4
    ): array {
        $startDate = Carbon::parse($preferredDate)->startOfDay();
        if ($startDate->lt(Carbon::today())) {
            $startDate = Carbon::today();
        }

        $suggestions = [];
        for ($dayOffset = 0; $dayOffset <= 14 && count($suggestions) < $limit; $dayOffset++) {
            $checkDate = $startDate->copy()->addDays($dayOffset);
            $dayData = $this->getAvailableSlots($doctor, $checkDate->toDateString());

            if (! $dayData['is_working_day']) {
                continue;
            }

            foreach ($dayData['slots'] as $slot) {
                if (! $slot['available']) {
                    continue;
                }

                if ($dayOffset === 0 && $preferredTime && substr($preferredTime, 0, 5) === $slot['time']) {
                    continue;
                }

                $suggestions[] = [
                    'doctor_id' => $doctor->id,
                    'doctor_name' => $doctor->display_name,
                    'date' => $checkDate->toDateString(),
                    'date_label' => $checkDate->format('D, M d, Y'),
                    'time' => $slot['time'],
                    'time_label' => $slot['label'],
                ];

                if (count($suggestions) >= $limit) {
                    break;
                }
            }
        }

        return $suggestions;
    }

    public function findDoctorByHint(
        ?string $doctorHint,
        ?string $specialtyHint = null,
        ?Collection $doctors = null,
        ?string $preferredDate = null,
        ?string $preferredTime = null
    ): ?Doctor {
        $doctors = $doctors ?: Doctor::where('is_active', true)->orderBy('id')->get();
        if ($doctors->isEmpty()) {
            return null;
        }

        $hintLower = Str::lower(trim((string) $doctorHint));
        if ($hintLower !== '') {
            // 1. Exact or full-name match first
            foreach ($doctors as $doc) {
                if (
                    Str::lower($doc->display_name) === $hintLower ||
                    Str::lower($doc->name) === $hintLower ||
                    Str::contains(Str::lower($doc->display_name), $hintLower) ||
                    Str::contains($hintLower, Str::lower($doc->name))
                ) {
                    return $doc;
                }
            }

            // 2. Word-boundary surname match (Dr. Santos, Dr. Reyes, Dr. Mendoza, Dr. Lim, Dr. Bautista)
            foreach ($doctors as $doc) {
                $parts = preg_split('/\s+/', trim($doc->name));
                $lastName = Str::lower((string) end($parts));
                if (strlen($lastName) >= 3 && preg_match('/\b' . preg_quote($lastName, '/') . '\b/i', $hintLower)) {
                    return $doc;
                }
            }
        }

        // 3. Specialty-based matching: pick an AVAILABLE doctor in that specialty for the requested slot
        $specLower = Str::lower(trim((string) $specialtyHint));
        if ($specLower !== '') {
            $specialtyMatches = $doctors->filter(function (Doctor $doc) use ($specLower) {
                $docSpec = Str::lower($doc->specialty);
                return $docSpec === $specLower
                    || Str::contains($docSpec, $specLower)
                    || Str::contains($specLower, $docSpec);
            })->values();

            if ($specialtyMatches->isNotEmpty()) {
                if ($preferredDate && $preferredTime) {
                    foreach ($specialtyMatches as $candidate) {
                        $check = $this->isSlotAvailable($candidate, $preferredDate, $preferredTime);
                        if ($check['available']) {
                            return $candidate;
                        }
                    }
                }

                return $specialtyMatches->first();
            }
        }

        // 4. General fallback: prefer any doctor open at the requested slot
        if ($preferredDate && $preferredTime) {
            foreach ($doctors as $candidate) {
                $check = $this->isSlotAvailable($candidate, $preferredDate, $preferredTime);
                if ($check['available']) {
                    return $candidate;
                }
            }
        }

        return $doctors->first();
    }
}
