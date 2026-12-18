<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $stats = [
            'total_patients' => Patient::count(),
            'total_appointments' => Appointment::count(),
            'today_appointments' => Appointment::whereDate('appointment_date', $today)->count(),
            'pending_appointments' => Appointment::where('status', Appointment::STATUS_PENDING)->count(),
            'urgent_pending' => Appointment::where('status', Appointment::STATUS_PENDING)
                ->where('urgency', Appointment::URGENCY_HIGH)
                ->count(),
            'approved_appointments' => Appointment::where('status', Appointment::STATUS_APPROVED)->count(),
            'completed_appointments' => Appointment::where('status', Appointment::STATUS_COMPLETED)->count(),
            'cancelled_appointments' => Appointment::where('status', Appointment::STATUS_CANCELLED)->count(),
        ];

        $upcomingAppointments = Appointment::with('patient')
            ->whereDate('appointment_date', '>=', $today)
            ->orderByRaw("CASE WHEN urgency = 'high' AND status = 'Pending' THEN 0 ELSE 1 END")
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(8)
            ->get();

        $doctors = Doctor::with([
            'schedules',
            'unavailabilities' => fn ($q) => $q->whereDate('unavailable_date', '>=', $today->toDateString())
                ->orderBy('unavailable_date'),
        ])
            ->withCount([
                'appointments as today_appointments_count' => fn ($q) => $q->whereDate('appointment_date', $today)
                    ->where('status', '!=', Appointment::STATUS_CANCELLED),
            ])
            ->where('is_active', true)
            ->orderByRaw("CASE specialty WHEN 'General Medicine' THEN 1 WHEN 'Internal Medicine' THEN 2 WHEN 'OB-GYN' THEN 3 ELSE 4 END")
            ->orderBy('id')
            ->get();

        $daysOfWeek = Doctor::DAYS_OF_WEEK;

        $statusChartData = [
            'labels' => Appointment::STATUSES,
            'counts' => [
                $stats['pending_appointments'],
                $stats['approved_appointments'],
                $stats['completed_appointments'],
                $stats['cancelled_appointments'],
            ],
        ];

        return view('dashboard', compact(
            'stats',
            'upcomingAppointments',
            'doctors',
            'daysOfWeek',
            'statusChartData'
        ));
    }
}
