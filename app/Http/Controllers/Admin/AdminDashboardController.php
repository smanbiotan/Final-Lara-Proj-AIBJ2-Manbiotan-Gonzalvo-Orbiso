<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_patients' => Patient::count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', Appointment::STATUS_PENDING)->count(),
            'urgent_pending' => Appointment::where('status', Appointment::STATUS_PENDING)
                ->where('urgency', Appointment::URGENCY_HIGH)
                ->count(),
            'approved_appointments' => Appointment::where('status', Appointment::STATUS_APPROVED)->count(),
            'completed_appointments' => Appointment::where('status', Appointment::STATUS_COMPLETED)->count(),
            'cancelled_appointments' => Appointment::where('status', Appointment::STATUS_CANCELLED)->count(),
            'total_staff' => User::where('role', User::ROLE_STAFF)->count(),
            'total_admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'total_patient_accounts' => User::where('role', User::ROLE_PATIENT)->count(),
            'active_doctors' => Doctor::where('is_active', true)->count(),
        ];

        $statusChartData = [
            'labels' => Appointment::STATUSES,
            'counts' => [
                $stats['pending_appointments'],
                $stats['approved_appointments'],
                $stats['completed_appointments'],
                $stats['cancelled_appointments'],
            ],
        ];

        $startMonth = Carbon::today()->startOfMonth()->subMonths(5);
        $endMonth = Carbon::today()->endOfMonth();

        $appointmentsInWindow = Appointment::whereBetween('appointment_date', [
            $startMonth->toDateString(),
            $endMonth->toDateString(),
        ])->get(['appointment_date']);

        $countsByMonthKey = $appointmentsInWindow
            ->groupBy(fn (Appointment $appt) => Carbon::parse($appt->appointment_date)->format('Y-m'))
            ->map(fn ($group) => $group->count());

        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $monthlyLabels[] = $month->format('M Y');
            $monthlyCounts[] = (int) ($countsByMonthKey->get($month->format('Y-m')) ?? 0);
        }

        $monthlyChartData = [
            'labels' => $monthlyLabels,
            'counts' => $monthlyCounts,
        ];

        $recentAppointments = Appointment::with('patient')
            ->latest('appointment_date')
            ->latest('appointment_time')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'statusChartData',
            'monthlyChartData',
            'recentAppointments'
        ));
    }
}
