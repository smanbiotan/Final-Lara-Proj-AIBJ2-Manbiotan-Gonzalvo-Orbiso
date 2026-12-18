@extends('layouts.app')

@section('title', 'Admin Analytics Dashboard — Clinic Appointment IMS')
@section('page-header', true)
@section('page-title', 'Administrator Console & Analytics')
@section('page-subtitle', 'System-wide appointment metrics, provider availability governance, and role accounts.')

@section('page-actions')
    <a href="{{ route('admin.doctor-availability.index') }}" class="btn btn-teal">Doctor Availability</a>
    <a href="{{ route('admin.staff.index') }}" class="btn btn-primary">Manage Staff Accounts</a>
@endsection

@section('content')
    <div class="kpi-grid kpi-grid-4">
        <div class="kpi-card">
            <span class="kpi-label">Registered Patients</span>
            <strong class="kpi-value">{{ $stats['total_patients'] }}</strong>
            <span class="kpi-meta">{{ $stats['total_patient_accounts'] }} portal user accounts</span>
        </div>
        <div class="kpi-card kpi-teal">
            <span class="kpi-label">Total Appointments</span>
            <strong class="kpi-value">{{ $stats['total_appointments'] }}</strong>
            <span class="kpi-meta">{{ $stats['approved_appointments'] }} approved · {{ $stats['completed_appointments'] }} completed</span>
        </div>
        <div class="kpi-card kpi-amber">
            <span class="kpi-label">Pending Triage</span>
            <strong class="kpi-value">{{ $stats['pending_appointments'] }}</strong>
            <span class="kpi-meta">{{ $stats['urgent_pending'] }} flagged URGENT</span>
        </div>
        <div class="kpi-card kpi-slate">
            <span class="kpi-label">Active Providers &amp; Staff</span>
            <strong class="kpi-value">{{ $stats['active_doctors'] }} / {{ $stats['total_staff'] }}</strong>
            <span class="kpi-meta">{{ $stats['active_doctors'] }} doctors · {{ $stats['total_staff'] }} staff · {{ $stats['total_admins'] }} admin</span>
        </div>
    </div>

    <div class="charts-grid">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Appointments by Status</h2>
                    <p class="panel-subtitle">Distribution across Pending, Approved, Completed, and Cancelled.</p>
                </div>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="adminStatusChart"></canvas>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">6-Month Appointment Trend</h2>
                    <p class="panel-subtitle">Monthly patient visit volume over the last 6 months.</p>
                </div>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="adminMonthlyChart"></canvas>
            </div>
        </section>
    </div>

    <section class="panel" style="margin-top: 1.5rem;">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Recent System Appointments</h2>
                <p class="panel-subtitle">Includes AI-booked and urgent triage flags across all providers.</p>
            </div>
            <a href="{{ route('appointments.index') }}" class="btn btn-outline btn-sm">View Full Schedule</a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Patient</th>
                        <th>Date &amp; Time</th>
                        <th>Doctor</th>
                        <th>Channel / Triage</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAppointments as $appt)
                        <tr>
                            <td><strong>{{ $appt->appointment_code }}</strong></td>
                            <td>{{ $appt->patient?->full_name ?? '—' }}</td>
                            <td>{{ $appt->appointment_date?->format('M d, Y') }} · {{ $appt->formatted_time }}</td>
                            <td>{{ $appt->doctor_name }}</td>
                            <td>
                                <span class="badge {{ $appt->isAiBooked() ? 'badge-ai' : 'badge-slate' }}">{{ $appt->booked_via_label }}</span>
                                @if($appt->isUrgent())
                                    <span class="badge badge-urgent">URGENT</span>
                                @endif
                            </td>
                            <td><span class="status-pill {{ $appt->status_badge_class }}">{{ $appt->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const statusCtx = document.getElementById('adminStatusChart');
            if (statusCtx) {
                new Chart(statusCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($statusChartData['labels']),
                        datasets: [{
                            data: @json($statusChartData['counts']),
                            backgroundColor: ['#f59e0b', '#0d9488', '#2563eb', '#e11d48'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
                });
            }

            const monthlyCtx = document.getElementById('adminMonthlyChart');
            if (monthlyCtx) {
                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($monthlyChartData['labels']),
                        datasets: [{
                            label: 'Appointments',
                            data: @json($monthlyChartData['counts']),
                            backgroundColor: '#0f766e',
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                        plugins: { legend: { display: false } }
                    }
                });
            }
        });
    </script>
@endpush
