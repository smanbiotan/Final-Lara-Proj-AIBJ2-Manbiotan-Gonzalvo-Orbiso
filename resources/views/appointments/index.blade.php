@extends('layouts.app')

@section('title', 'Appointments — Clinic Appointment IMS')
@section('page-header', true)
@section('page-title', 'Appointment Schedule & Triage')
@section('page-subtitle', 'Approve, complete, or reschedule outpatient visits — including AI-booked patient requests.')

@section('page-actions')
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Schedule Appointment</a>
@endsection

@section('content')
    <section class="panel" style="margin-bottom: 1.25rem;">
        <form method="GET" action="{{ route('appointments.index') }}" class="filter-bar">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search code, patient, doctor, or reason..." class="form-control">
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                @foreach($statuses as $st)
                    <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date }}" class="form-control">
            <button type="submit" class="btn btn-primary">Filter</button>
            @if($search !== '' || $status !== '' || $date !== '')
                <a href="{{ route('appointments.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>
    </section>

    <section class="panel">
        @if($appointments->isEmpty())
            <div class="empty-state">
                <p>No appointments matched your current filter.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Patient</th>
                            <th>Date &amp; Time</th>
                            <th>Provider</th>
                            <th>Reason &amp; Channel</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointments as $appointment)
                            <tr>
                                <td>
                                    <a href="{{ route('appointments.show', $appointment) }}" class="table-link">{{ $appointment->appointment_code }}</a>
                                </td>
                                <td>
                                    <a href="{{ route('patients.show', $appointment->patient) }}" class="table-link">
                                        {{ $appointment->patient?->full_name ?? '—' }}
                                    </a>
                                    <div class="text-xs text-muted">{{ $appointment->patient?->patient_code }}</div>
                                </td>
                                <td>
                                    <div>{{ $appointment->appointment_date?->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $appointment->formatted_time }}</small>
                                </td>
                                <td>{{ $appointment->doctor_name }}</td>
                                <td>
                                    <div>{{ $appointment->reason_for_visit }}</div>
                                    <div class="inline-badges" style="margin-top: 0.2rem;">
                                        <span class="badge {{ $appointment->isAiBooked() ? 'badge-ai' : 'badge-slate' }}">
                                            {{ $appointment->booked_via_label }}
                                        </span>
                                        @if($appointment->isUrgent())
                                            <span class="badge badge-urgent">URGENT</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="status-pill {{ $appointment->status_badge_class }}">{{ $appointment->status }}</span>
                                </td>
                                <td class="text-right">
                                    <div class="table-actions">
                                        @if($appointment->status === \App\Models\Appointment::STATUS_PENDING)
                                            <form method="POST" action="{{ route('appointments.status', $appointment) }}" class="inline-form">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="Approved">
                                                <button type="submit" class="btn btn-teal btn-sm">Approve</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-outline btn-sm">Edit</a>
                                        @if(auth()->user()->isAdmin())
                                            <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" class="inline-form" onsubmit="return confirm('Delete appointment {{ $appointment->appointment_code }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $appointments->links() }}</div>
        @endif
    </section>
@endsection
