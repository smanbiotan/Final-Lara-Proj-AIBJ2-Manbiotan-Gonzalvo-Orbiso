<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\DoctorUnavailability;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorAvailabilityController extends Controller
{
    public function index(Request $request): View
    {
        $doctors = Doctor::with([
            'schedules',
            'unavailabilities' => fn ($q) => $q->whereDate('unavailable_date', '>=', now()->toDateString())
                ->orderBy('unavailable_date'),
        ])
            ->orderByRaw("CASE specialty WHEN 'General Medicine' THEN 1 WHEN 'Internal Medicine' THEN 2 WHEN 'OB-GYN' THEN 3 ELSE 4 END")
            ->orderBy('id')
            ->get();

        $selectedDoctorId = $request->integer('doctor_id') ?: $doctors->first()?->id;
        $selectedDoctor = $doctors->firstWhere('id', $selectedDoctorId) ?: $doctors->first();
        $daysOfWeek = Doctor::DAYS_OF_WEEK;

        return view('admin.doctor-availability.index', compact(
            'doctors',
            'selectedDoctor',
            'daysOfWeek'
        ));
    }

    public function updateSchedule(Request $request, Doctor $doctor): RedirectResponse
    {
        $validated = $request->validate([
            'slot_duration_minutes' => ['required', 'integer', 'in:15,20,30,45,60'],
            'is_active' => ['nullable', 'boolean'],
            'days' => ['required', 'array'],
            'days.*.is_available' => ['nullable'],
            'days.*.start_time' => ['required', 'date_format:H:i'],
            'days.*.end_time' => ['required', 'date_format:H:i'],
        ]);

        $doctor->update([
            'slot_duration_minutes' => (int) $validated['slot_duration_minutes'],
            'is_active' => $request->boolean('is_active'),
        ]);

        foreach (Doctor::DAYS_OF_WEEK as $dayNum => $dayLabel) {
            $row = $validated['days'][$dayNum] ?? null;
            if (! $row) {
                continue;
            }

            $isAvailable = isset($row['is_available']) && (bool) $row['is_available'];
            $start = $row['start_time'];
            $end = $row['end_time'];

            if ($isAvailable && $end <= $start) {
                return redirect()->route('admin.doctor-availability.index', ['doctor_id' => $doctor->id])
                    ->with('error', "Invalid hours for {$dayLabel}: End time must be later than Start time.");
            }

            DoctorSchedule::updateOrCreate(
                ['doctor_id' => $doctor->id, 'day_of_week' => $dayNum],
                [
                    'start_time' => $start . ':00',
                    'end_time' => $end . ':00',
                    'is_available' => $isAvailable,
                ]
            );
        }

        return redirect()->route('admin.doctor-availability.index', ['doctor_id' => $doctor->id])
            ->with('success', "Weekly duty schedule updated for {$doctor->name}.");
    }

    public function storeUnavailability(Request $request, Doctor $doctor): RedirectResponse
    {
        $validated = $request->validate([
            'unavailable_date' => ['required', 'date', 'after_or_equal:today'],
            'full_day' => ['nullable', 'boolean'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $isFullDay = $request->boolean('full_day') || empty($validated['start_time']) || empty($validated['end_time']);

        if (! $isFullDay && $validated['end_time'] <= $validated['start_time']) {
            return redirect()->route('admin.doctor-availability.index', ['doctor_id' => $doctor->id])
                ->with('error', 'Block end time must be later than start time.');
        }

        DoctorUnavailability::create([
            'doctor_id' => $doctor->id,
            'unavailable_date' => $validated['unavailable_date'],
            'start_time' => $isFullDay ? null : ($validated['start_time'] . ':00'),
            'end_time' => $isFullDay ? null : ($validated['end_time'] . ':00'),
            'reason' => $validated['reason'] ?: 'Scheduled Leave / Clinic Block',
        ]);

        return redirect()->route('admin.doctor-availability.index', ['doctor_id' => $doctor->id])
            ->with('success', "Added unavailability block for {$doctor->name} on {$validated['unavailable_date']}.");
    }

    public function destroyUnavailability(DoctorUnavailability $unavailability): RedirectResponse
    {
        $doctorId = $unavailability->doctor_id;
        $dateLabel = $unavailability->unavailable_date?->format('M d, Y');
        $unavailability->delete();

        return redirect()->route('admin.doctor-availability.index', ['doctor_id' => $doctorId])
            ->with('success', "Removed unavailability block for {$dateLabel}.");
    }
}
