<x-app-layout>
    <x-slot name="title">Admin Dashboard</x-slot>
    <x-slot name="header">
        <div style="display:flex;align-items:center;gap:10px;">
            <h1 class="topbar-title">Administrator Dashboard</h1>
            <span class="badge badge-admin">Admin Only</span>
        </div>
    </x-slot>

    <section class="grid-kpi">
        <div class="kpi-card kpi-card-teal">
            <p class="kpi-label">Total Patients</p>
            <p class="kpi-value">{{ number_format($stats['total_patients']) }}</p>
            <span class="kpi-meta">Registered clinic profiles</span>
        </div>

        <div class="kpi-card kpi-card-sky">
            <p class="kpi-label">Total Appointments</p>
            <p class="kpi-value">{{ number_format($stats['total_appointments']) }}</p>
            <span class="kpi-meta">{{ $stats['approved_appointments'] }} approved • {{ $stats['cancelled_appointments'] }} cancelled</span>
        </div>

        <div class="kpi-card kpi-card-amber">
            <p class="kpi-label text-warning">Pending Appointments</p>
            <p class="kpi-value text-warning">{{ number_format($stats['pending_appointments']) }}</p>
            <span class="kpi-meta">Awaiting confirmation</span>
        </div>

        <div class="kpi-card kpi-card-emerald">
            <p class="kpi-label text-success">Completed Appointments</p>
            <p class="kpi-value text-success">{{ number_format($stats['completed_appointments']) }}</p>
            <span class="kpi-meta">Successfully served visits</span>
        </div>
    </section>

    <div class="card quick-bar">
        <div class="text-muted">
            <span class="text-bold">Quick Management:</span>
            {{ $stats['total_admins'] }} Admin • {{ $stats['total_staff'] }} Staff accounts active
        </div>
        <div class="toolbar-actions">
            <a href="{{ route('patients.index') }}" class="btn btn-secondary btn-sm">Manage Patients</a>
            <a href="{{ route('appointments.index') }}" class="btn btn-secondary btn-sm">Manage Appointments</a>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-primary btn-sm">Manage Staff Accounts</a>
        </div>
    </div>

    <div class="grid-charts">
        <div class="card card-body">
            <h2 class="card-title">Monthly Appointments Trend</h2>
            <p class="card-subtitle">Total appointments scheduled over the last 6 months (Eloquent-backed)</p>
            <div class="chart-container">
                <canvas
                    id="appointmentsMonthlyChart"
                    data-labels='@json($monthlyChartData["labels"])'
                    data-values='@json($monthlyChartData["counts"])'
                ></canvas>
            </div>
        </div>

        <div class="card card-body">
            <h2 class="card-title">Appointments by Status</h2>
            <p class="card-subtitle">Breakdown across all appointment statuses</p>
            <div class="chart-container">
                <canvas
                    id="appointmentsStatusChart"
                    data-labels='@json($statusChartData["labels"])'
                    data-values='@json($statusChartData["counts"])'
                ></canvas>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Recent Appointments</h2>
                <p class="card-subtitle">Latest 10 clinic appointment records across all providers</p>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <label for="dashboard-recent-status-filter" class="text-small text-semibold text-muted">Quick filter:</label>
                <select id="dashboard-recent-status-filter" class="form-control" style="width:auto;padding:6px 10px;font-size:12px;">
                    <option value="">All Statuses</option>
                    @foreach (\App\Models\Appointment::STATUSES as $st)
                        <option value="{{ $st }}">{{ $st }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Patient</th>
                        <th>Date &amp; Time</th>
                        <th>Provider</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentAppointments as $appointment)
                        <tr data-recent-appointment-row data-status="{{ $appointment->status }}">
                            <td class="text-mono text-small text-semibold">{{ $appointment->appointment_code }}</td>
                            <td>
                                <a href="{{ route('patients.show', $appointment->patient) }}" class="text-bold">
                                    {{ $appointment->patient->full_name }}
                                </a>
                                <p class="text-small text-muted">{{ $appointment->patient->patient_code }}</p>
                            </td>
                            <td class="whitespace-nowrap">
                                <p class="text-semibold">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                                <p class="text-small text-muted">{{ $appointment->formatted_time }}</p>
                            </td>
                            <td class="text-muted">{{ $appointment->doctor_name }}</td>
                            <td class="whitespace-nowrap">
                                <span class="status-pill {{ $appointment->status_badge_class }}">{{ $appointment->status }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('appointments.show', $appointment) }}" class="action-link text-clinic">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">No appointments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
