<x-app-layout>
    <x-slot name="title">Overview Dashboard</x-slot>
    <x-slot name="header">
        <h1 class="topbar-title">Clinic Overview Dashboard</h1>
    </x-slot>

    <section class="hero-banner">
        <div>
            <p class="hero-banner-kicker">{{ Auth::user()->roleLabel() }} Workspace</p>
            <h2>Welcome back, {{ Auth::user()->name }}</h2>
            <p>Manage outpatient records, schedule clinic visits, and monitor daily appointments.</p>
        </div>
        <div class="hero-banner-actions">
            <a href="{{ route('patients.create') }}" class="btn btn-white">+ Register Patient</a>
            <a href="{{ route('appointments.create') }}" class="btn btn-ghost-light">+ New Appointment</a>
        </div>
    </section>

    <section class="grid-kpi">
        <div class="kpi-card">
            <p class="kpi-label">Total Patients</p>
            <p class="kpi-value">{{ number_format($stats['total_patients']) }}</p>
            <a href="{{ route('patients.index') }}" class="kpi-meta text-semibold text-clinic">View directory &rarr;</a>
        </div>
        <div class="kpi-card">
            <p class="kpi-label">Total Appointments</p>
            <p class="kpi-value">{{ number_format($stats['total_appointments']) }}</p>
            <span class="kpi-meta">{{ $stats['today_appointments'] }} scheduled today</span>
        </div>
        <div class="kpi-card">
            <p class="kpi-label text-warning">Pending Review</p>
            <p class="kpi-value text-warning">{{ number_format($stats['pending_appointments']) }}</p>
            <a href="{{ route('appointments.index', ['status' => 'Pending']) }}" class="kpi-meta text-semibold text-warning">Review pending &rarr;</a>
        </div>
        <div class="kpi-card">
            <p class="kpi-label text-success">Completed Visits</p>
            <p class="kpi-value text-success">{{ number_format($stats['completed_appointments']) }}</p>
            <a href="{{ route('appointments.index', ['status' => 'Completed']) }}" class="kpi-meta text-semibold text-success">View completed &rarr;</a>
        </div>
    </section>

    <div class="grid-asymmetric">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Upcoming Appointments</h3>
                    <p class="card-subtitle">Scheduled from today onwards</p>
                </div>
                <a href="{{ route('appointments.index') }}" class="text-small text-semibold">View all</a>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Schedule</th>
                            <th>Provider</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($upcomingAppointments as $appointment)
                            <tr>
                                <td>
                                    <a href="{{ route('appointments.show', $appointment) }}" class="text-bold">
                                        {{ $appointment->patient->full_name }}
                                    </a>
                                    <p class="text-small text-muted">{{ $appointment->appointment_code }}</p>
                                </td>
                                <td class="whitespace-nowrap">
                                    <p class="text-semibold">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                                    <p class="text-small text-muted">{{ $appointment->formatted_time }}</p>
                                </td>
                                <td class="text-muted">{{ $appointment->doctor_name }}</td>
                                <td class="whitespace-nowrap">
                                    <span class="status-pill {{ $appointment->status_badge_class }}">{{ $appointment->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">No upcoming appointments scheduled yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-body">
            <h3 class="card-title">Appointments by Status</h3>
            <p class="card-subtitle">Live distribution from the database</p>
            <div class="chart-container">
                <canvas
                    id="appointmentsStatusChart"
                    data-labels='@json($statusChartData["labels"])'
                    data-values='@json($statusChartData["counts"])'
                ></canvas>
            </div>
        </div>
    </div>
</x-app-layout>
