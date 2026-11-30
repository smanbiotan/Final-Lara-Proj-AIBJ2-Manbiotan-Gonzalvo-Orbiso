<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\View\View;

/**
 * Staff & General Authenticated Dashboard Controller.
 * Owned by Member 1 — Sherwin Alvin Manbiotan.
 */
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
            'approved_appointments' => Appointment::where('status', Appointment::STATUS_APPROVED)->count(),
            'completed_appointments' => Appointment::where('status', Appointment::STATUS_COMPLETED)->count(),
            'cancelled_appointments' => Appointment::where('status', Appointment::STATUS_CANCELLED)->count(),
        ];

        $upcomingAppointments = Appointment::with('patient')
            ->whereDate('appointment_date', '>=', $today)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(8)
            ->get();

        $statusChartData = [
            'labels' => Appointment::STATUSES,
            'counts' => [
                $stats['pending_appointments'],
                $stats['approved_appointments'],
                $stats['completed_appointments'],
                $stats['cancelled_appointments'],
            ],
        ];

        return view('dashboard', compact('stats', 'upcomingAppointments', 'statusChartData'));
    }
}
