<x-app-layout>
    <x-slot name="title">Appointments</x-slot>
    <x-slot name="header">
        <h1 class="topbar-title">Appointment Management</h1>
    </x-slot>

    <div class="filter-pills">
        <a href="{{ route('appointments.index', array_filter(['search' => $search, 'date' => $date])) }}"
           class="filter-pill {{ $status === '' ? 'active' : '' }}">
            All ({{ $statusCounts['all'] }})
        </a>
        @foreach ($statuses as $st)
            <a href="{{ route('appointments.index', array_filter(['search' => $search, 'status' => $st, 'date' => $date])) }}"
               class="filter-pill {{ $status === $st ? 'active' : '' }}">
                {{ $st }} ({{ $statusCounts[$st] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="card toolbar-card">
        <form id="appointment-filter-form" method="GET" action="{{ route('appointments.index') }}" class="toolbar-form toolbar-form-appointments">
            <div class="form-group">
                <label for="appointment-search-input" class="form-label">Search Appointments</label>
                <input type="text" id="appointment-search-input" name="search" value="{{ $search }}" placeholder="Patient name, code, doctor, or reason..." class="form-control">
            </div>

            <div class="form-group">
                <label for="appointment-status-filter" class="form-label">Status</label>
                <select id="appointment-status-filter" name="status" class="form-control">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="appointment-date-filter" class="form-label">Appointment Date</label>
                <input type="date" id="appointment-date-filter" name="date" value="{{ $date }}" class="form-control">
            </div>
        </form>

        <div class="toolbar-actions">
            <button type="submit" form="appointment-filter-form" class="btn btn-secondary">Filter</button>
            @if ($search || $status || $date)
                <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Reset</a>
            @endif
            <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ New Appointment</a>
        </div>
    </div>

    <div class="card">
        <div class="table-meta-bar">
            <span>Showing <strong>{{ $appointments->firstItem() ?? 0 }}</strong> to <strong>{{ $appointments->lastItem() ?? 0 }}</strong> of <strong>{{ $appointments->total() }}</strong> appointment(s)</span>
            @if (! Auth::user()->isAdmin())
                <span>Delete action restricted to Administrators</span>
            @endif
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Patient</th>
                        <th>Schedule</th>
                        <th>Provider &amp; Reason</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td class="whitespace-nowrap">
                                <span class="code-tag">{{ $appointment->appointment_code }}</span>
                            </td>
                            <td>
                                <a href="{{ route('patients.show', $appointment->patient) }}" class="text-bold">
                                    {{ $appointment->patient->full_name }}
                                </a>
                                <p class="text-small text-muted">{{ $appointment->patient->patient_code }} • {{ $appointment->patient->contact_number }}</p>
                            </td>
                            <td class="whitespace-nowrap">
                                <p class="text-semibold">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                                <p class="text-small text-muted">{{ $appointment->formatted_time }}</p>
                            </td>
                            <td>
                                <p class="text-semibold">{{ $appointment->doctor_name }}</p>
                                <p class="text-small text-muted">{{ \Illuminate\Support\Str::limit($appointment->reason_for_visit, 55) }}</p>
                            </td>
                            <td class="whitespace-nowrap">
                                <span class="status-pill {{ $appointment->status_badge_class }}">{{ $appointment->status }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="table-actions">
                                    <a href="{{ route('appointments.show', $appointment) }}" class="action-link action-view">View</a>
                                    <a href="{{ route('appointments.edit', $appointment) }}" class="action-link action-edit">Edit</a>
                                    @can('delete', $appointment)
                                        <button
                                            type="button"
                                            data-delete-trigger
                                            data-delete-url="{{ route('appointments.destroy', $appointment) }}"
                                            data-delete-name="{{ $appointment->appointment_code }} for {{ $appointment->patient->full_name }}"
                                            data-delete-type="Appointment"
                                            class="action-link action-delete"
                                        >
                                            Delete
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <p class="empty-state-title">No appointments found for the selected filters.</p>
                                <p class="text-small">Adjust the search filters or schedule a new appointment.</p>
                                <div class="mt-4">
                                    <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">Schedule Appointment</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($appointments->hasPages())
            <div class="pagination-wrapper">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
