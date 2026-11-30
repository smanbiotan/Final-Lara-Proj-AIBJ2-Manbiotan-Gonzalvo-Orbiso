<x-app-layout>
    <x-slot name="title">{{ $patient->full_name }} — Patient Details</x-slot>
    <x-slot name="header">
        <div class="breadcrumb">
            <a href="{{ route('patients.index') }}">Patients</a>
            <span class="breadcrumb-sep">/</span>
            <h1 class="topbar-title">{{ $patient->patient_code }}</h1>
        </div>
    </x-slot>

    <div class="grid-sidebar-left">
        <div class="card card-body">
            <div style="border-bottom:1px solid var(--slate-200);padding-bottom:14px;margin-bottom:16px;">
                <span class="code-tag">{{ $patient->patient_code }}</span>
                <h2 style="font-size:20px;font-weight:800;color:var(--slate-900);margin-top:8px;">{{ $patient->full_name }}</h2>
                <p class="text-muted">{{ $patient->sex }} • {{ $patient->age }} years old</p>
            </div>

            <dl class="detail-list">
                <div>
                    <dt class="detail-label">Date of Birth</dt>
                    <dd class="detail-value">{{ $patient->date_of_birth->format('F d, Y') }}</dd>
                </div>
                <div>
                    <dt class="detail-label">Contact Number</dt>
                    <dd class="detail-value">{{ $patient->contact_number }}</dd>
                </div>
                <div>
                    <dt class="detail-label">Email</dt>
                    <dd class="detail-value">{{ $patient->email ?: 'Not provided' }}</dd>
                </div>
                <div>
                    <dt class="detail-label">Home Address</dt>
                    <dd class="detail-value">{{ $patient->address }}</dd>
                </div>
                <div class="form-section-divider">
                    <dt class="detail-label">Emergency Contact</dt>
                    <dd class="detail-value">{{ $patient->emergency_contact_name ?: 'Not provided' }}</dd>
                    @if ($patient->emergency_contact_number)
                        <dd class="text-small text-muted">{{ $patient->emergency_contact_number }}</dd>
                    @endif
                </div>
                <div class="form-section-divider text-xs text-muted">
                    Registered {{ $patient->created_at->format('M d, Y') }} • Updated {{ $patient->updated_at->diffForHumans() }}
                </div>
            </dl>

            <div class="toolbar-actions mt-5">
                <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="btn btn-primary btn-sm" style="flex:1;">
                    + Book Appointment
                </a>
                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-secondary btn-sm">Edit</a>
                @can('delete', $patient)
                    <button
                        type="button"
                        data-delete-trigger
                        data-delete-url="{{ route('patients.destroy', $patient) }}"
                        data-delete-name="{{ $patient->full_name }} ({{ $patient->patient_code }})"
                        data-delete-type="Patient Record"
                        class="btn btn-danger btn-sm"
                    >
                        Delete
                    </button>
                @endcan
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Appointment History</h3>
                    <p class="card-subtitle">{{ $patient->appointments->count() }} linked appointment record(s)</p>
                </div>
                <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="text-small text-semibold">+ Schedule New</a>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Date &amp; Time</th>
                            <th>Provider &amp; Reason</th>
                            <th>Status</th>
                            <th class="text-right">View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($patient->appointments as $appointment)
                            <tr>
                                <td class="text-mono text-small text-semibold">{{ $appointment->appointment_code }}</td>
                                <td class="whitespace-nowrap">
                                    <p class="text-semibold">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                                    <p class="text-small text-muted">{{ $appointment->formatted_time }}</p>
                                </td>
                                <td>
                                    <p class="text-semibold">{{ $appointment->doctor_name }}</p>
                                    <p class="text-small text-muted">{{ $appointment->reason_for_visit }}</p>
                                </td>
                                <td class="whitespace-nowrap">
                                    <span class="status-pill {{ $appointment->status_badge_class }}">{{ $appointment->status }}</span>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('appointments.show', $appointment) }}" class="action-link text-clinic">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">This patient has no appointments recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
