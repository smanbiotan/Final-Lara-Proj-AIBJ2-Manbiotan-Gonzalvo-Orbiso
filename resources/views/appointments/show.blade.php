<x-app-layout>
    <x-slot name="title">{{ $appointment->appointment_code }} — Appointment Details</x-slot>
    <x-slot name="header">
        <div class="breadcrumb">
            <a href="{{ route('appointments.index') }}">Appointments</a>
            <span class="breadcrumb-sep">/</span>
            <h1 class="topbar-title">{{ $appointment->appointment_code }}</h1>
        </div>
    </x-slot>

    <div class="grid-asymmetric">
        <div class="card card-body">
            <div class="auth-row-between" style="border-bottom:1px solid var(--slate-200);padding-bottom:16px;margin-bottom:18px;align-items:flex-start;">
                <div>
                    <span class="code-tag">{{ $appointment->appointment_code }}</span>
                    <h2 style="font-size:22px;font-weight:800;color:var(--slate-900);margin-top:8px;">{{ $appointment->reason_for_visit }}</h2>
                    <p class="text-muted mt-1">{{ $appointment->doctor_name }}</p>
                </div>
                <span class="status-pill {{ $appointment->status_badge_class }}">{{ $appointment->status }}</span>
            </div>

            <dl class="detail-list-grid">
                <div>
                    <dt class="detail-label">Appointment Date</dt>
                    <dd class="detail-value text-semibold">{{ $appointment->appointment_date->format('l, F d, Y') }}</dd>
                </div>
                <div>
                    <dt class="detail-label">Scheduled Time</dt>
                    <dd class="detail-value text-semibold">{{ $appointment->formatted_time }}</dd>
                </div>
                <div class="span-2">
                    <dt class="detail-label">Notes</dt>
                    <dd class="notes-box mt-1">
                        {{ $appointment->notes ?: 'No additional notes recorded for this appointment.' }}
                    </dd>
                </div>
            </dl>

            <div class="form-section-divider mt-5">
                <form method="POST" action="{{ route('appointments.status', $appointment) }}" class="inline-status-form">
                    @csrf
                    @method('PATCH')
                    <div class="form-group">
                        <label for="quick_status" class="form-label">Quick Status Update</label>
                        <select id="quick_status" name="status" class="form-control">
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" @selected($appointment->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
            </div>

            <div class="form-section-divider mt-5 auth-row-between">
                <a href="{{ route('appointments.index') }}" class="btn btn-secondary btn-sm">&larr; Back to Appointments</a>
                <div class="toolbar-actions">
                    <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-secondary btn-sm">Edit Appointment</a>
                    @can('delete', $appointment)
                        <button
                            type="button"
                            data-delete-trigger
                            data-delete-url="{{ route('appointments.destroy', $appointment) }}"
                            data-delete-name="{{ $appointment->appointment_code }} for {{ $appointment->patient->full_name }}"
                            data-delete-type="Appointment"
                            class="btn btn-danger btn-sm"
                        >
                            Delete
                        </button>
                    @endcan
                </div>
            </div>
        </div>

        <div class="card card-body" style="align-self:start;">
            <div class="auth-row-between" style="border-bottom:1px solid var(--slate-200);padding-bottom:12px;margin-bottom:14px;">
                <h3 class="card-title">Linked Patient</h3>
                <span class="text-mono text-small text-semibold text-clinic">{{ $appointment->patient->patient_code }}</span>
            </div>

            <div class="detail-list">
                <div>
                    <p style="font-size:17px;font-weight:800;color:var(--slate-900);">{{ $appointment->patient->full_name }}</p>
                    <p class="text-small text-muted">{{ $appointment->patient->sex }} • {{ $appointment->patient->age }} years old</p>
                </div>
                <div>
                    <p class="detail-label">Contact Number</p>
                    <p class="detail-value">{{ $appointment->patient->contact_number }}</p>
                </div>
                <div>
                    <p class="detail-label">Email</p>
                    <p class="detail-value">{{ $appointment->patient->email ?: 'Not provided' }}</p>
                </div>
                <div>
                    <p class="detail-label">Address</p>
                    <p class="detail-value">{{ $appointment->patient->address }}</p>
                </div>
                @if ($appointment->patient->emergency_contact_name)
                    <div class="form-section-divider">
                        <p class="detail-label">Emergency Contact</p>
                        <p class="detail-value">{{ $appointment->patient->emergency_contact_name }}</p>
                        <p class="text-small text-muted">{{ $appointment->patient->emergency_contact_number }}</p>
                    </div>
                @endif
            </div>

            <div class="form-section-divider mt-4">
                <a href="{{ route('patients.show', $appointment->patient) }}" class="btn btn-secondary btn-sm btn-full">
                    Open Full Patient Profile
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
