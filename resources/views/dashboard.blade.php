@extends('layouts.app')

@section('title', 'Clinic Staff Dashboard — Clinic Appointment IMS')
@section('page-header', true)
@section('page-title', 'Clinic Operations Dashboard')
@section('page-subtitle', 'Daily patient intake, AI appointment triage, and upcoming consultation schedule.')

@section('page-actions')
    <a href="{{ route('patients.create') }}" class="btn btn-outline">+ Register Patient</a>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ New Appointment</a>
@endsection

@section('content')
    <div class="kpi-grid kpi-grid-4">
        <div class="kpi-card">
            <span class="kpi-label">Total Patients</span>
            <strong class="kpi-value">{{ $stats['total_patients'] }}</strong>
            <span class="kpi-meta">Active clinic registry</span>
        </div>
        <div class="kpi-card kpi-teal">
            <span class="kpi-label">Today's Visits</span>
            <strong class="kpi-value">{{ $stats['today_appointments'] }}</strong>
            <span class="kpi-meta">{{ now()->format('M d, Y') }}</span>
        </div>
        <div class="kpi-card kpi-amber">
            <span class="kpi-label">Pending Queue</span>
            <strong class="kpi-value">{{ $stats['pending_appointments'] }}</strong>
            <span class="kpi-meta">{{ $stats['urgent_pending'] }} urgent priority</span>
        </div>
        <div class="kpi-card kpi-slate">
            <span class="kpi-label">Approved / Completed</span>
            <strong class="kpi-value">{{ $stats['approved_appointments'] }} / {{ $stats['completed_appointments'] }}</strong>
            <span class="kpi-meta">Confirmed &amp; finished</span>
        </div>
    </div>

    <div class="dashboard-main-grid">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Upcoming &amp; Priority Triage Queue</h2>
                    <p class="panel-subtitle">Urgent pending requests appear at the top for immediate clinic staff action.</p>
                </div>
                <a href="{{ route('appointments.index') }}" class="btn btn-outline btn-sm">All Appointments</a>
            </div>

            @if($upcomingAppointments->isEmpty())
                <div class="empty-state">
                    <p>No upcoming appointments scheduled.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Patient</th>
                                <th>Date &amp; Time</th>
                                <th>Doctor</th>
                                <th>Triage / Source</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $appt)
                                <tr>
                                    <td>
                                        <a href="{{ route('appointments.show', $appt) }}" class="table-link">{{ $appt->appointment_code }}</a>
                                    </td>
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
            @endif
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Status Breakdown</h2>
                    <p class="panel-subtitle">Current clinic queue distribution.</p>
                </div>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="staffStatusChart"></canvas>
            </div>
        </section>
    </div>
    @include('partials.doctor-schedules', [
        'doctors' => $doctors,
        'daysOfWeek' => $daysOfWeek,
        'context' => 'staff',
    ])
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('staffStatusChart');
            if (!ctx || typeof Chart === 'undefined') return;
            new Chart(ctx, {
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
        });
    </script>
@endpush
