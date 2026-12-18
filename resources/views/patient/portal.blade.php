@extends('layouts.app')

@section('title', 'Patient Portal — Clinic Appointment IMS')
@section('page-header', true)
@section('page-title', 'Welcome, ' . $patient->first_name)
@section('page-subtitle', 'Patient ID: ' . $patient->patient_code . ' · Book appointments via AI Assistant or live doctor slot picker.')

@section('content')
    <div class="kpi-grid kpi-grid-4">
        <div class="kpi-card">
            <span class="kpi-label">My Appointments</span>
            <strong class="kpi-value">{{ $stats['total'] }}</strong>
            <span class="kpi-meta">All-time visits</span>
        </div>
        <div class="kpi-card kpi-amber">
            <span class="kpi-label">Pending Approval</span>
            <strong class="kpi-value">{{ $stats['pending'] }}</strong>
            <span class="kpi-meta">Awaiting clinic confirmation</span>
        </div>
        <div class="kpi-card kpi-teal">
            <span class="kpi-label">Approved Visits</span>
            <strong class="kpi-value">{{ $stats['approved'] }}</strong>
            <span class="kpi-meta">Confirmed on schedule</span>
        </div>
        <div class="kpi-card kpi-slate">
            <span class="kpi-label">Completed</span>
            <strong class="kpi-value">{{ $stats['completed'] }}</strong>
            <span class="kpi-meta">Past consultations</span>
        </div>
    </div>

    @if (session('slot_alternatives') && count(session('slot_alternatives')) > 0)
        <div class="panel panel-warning" style="margin-bottom: 1.5rem;">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Suggested Available Slots Nearby</h2>
                    <p class="panel-subtitle">Click any open slot below to pre-fill the manual booking form immediately.</p>
                </div>
            </div>
            <div class="slot-chip-grid">
                @foreach (session('slot_alternatives') as $alt)
                    <button
                        type="button"
                        class="slot-chip is-available"
                        data-apply-suggestion
                        data-doctor-id="{{ $alt['doctor_id'] }}"
                        data-date="{{ $alt['date'] }}"
                        data-time="{{ $alt['time'] }}"
                        data-reason="{{ session('slot_alternatives_reason') }}"
                    >
                        <strong>{{ $alt['date_label'] }} · {{ $alt['time_label'] }}</strong>
                        <span>{{ $alt['doctor_name'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <div class="portal-booking-stack">
        <section class="panel" id="manualBookingPanel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Manual Slot Booking</h2>
                    <p class="panel-subtitle">Select a doctor and date to inspect real-time available 30-minute slots.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('patient.book.manual') }}" class="stack-form" id="manualBookingForm">
                @csrf

                <div class="form-grid-3">
                    @php
                        $specialtyOrder = ['General Medicine', 'Internal Medicine', 'OB-GYN'];
                        $groupedDoctors = $doctors
                            ->groupBy('specialty')
                            ->sortBy(function ($group, $specialty) use ($specialtyOrder) {
                                $pos = array_search($specialty, $specialtyOrder, true);
                                return $pos === false ? 999 : $pos;
                            });
                        $defaultDoctorId = (int) old('doctor_id', $doctors->first()?->id);
                    @endphp
                    <div class="form-group">
                        <label for="manualDoctorId" class="form-label">Clinic Doctor <span class="req">*</span></label>
                        <select
                            id="manualDoctorId"
                            name="doctor_id"
                            required
                            class="form-control @error('doctor_id') is-invalid @enderror"
                            data-slots-endpoint="{{ route('patient.slots.preview') }}"
                        >
                            @foreach($groupedDoctors as $specialty => $specialtyDoctors)
                                <optgroup label="{{ $specialty }}">
                                    @foreach($specialtyDoctors as $doc)
                                        <option value="{{ $doc->id }}" @selected($defaultDoctorId === $doc->id)>
                                            {{ $doc->display_name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('doctor_id') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="manualDate" class="form-label">Preferred Date <span class="req">*</span></label>
                        <input
                            id="manualDate"
                            type="date"
                            name="appointment_date"
                            value="{{ old('appointment_date', now()->addDay()->toDateString()) }}"
                            min="{{ now()->toDateString() }}"
                            required
                            class="form-control @error('appointment_date') is-invalid @enderror"
                        >
                        @error('appointment_date') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="manualTime" class="form-label">Available Time Slot <span class="req">*</span></label>
                        <input
                            id="manualTime"
                            type="time"
                            name="appointment_time"
                            value="{{ old('appointment_time', '') }}"
                            required
                            class="form-control @error('appointment_time') is-invalid @enderror"
                        >
                        @error('appointment_time') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="slot-preview-box" id="slotPreviewContainer" aria-live="polite">
                    <span class="text-xs text-muted">Loading live slots for selected doctor and date...</span>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="manualReason" class="form-label">Reason for Visit <span class="req">*</span></label>
                        <input
                            id="manualReason"
                            type="text"
                            name="reason_for_visit"
                            value="{{ old('reason_for_visit') }}"
                            required
                            maxlength="255"
                            class="form-control @error('reason_for_visit') is-invalid @enderror"
                            placeholder="e.g., Follow-up lab review, headache, prenatal checkup"
                        >
                        @error('reason_for_visit') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="manualNotes" class="form-label">Additional Notes (Optional)</label>
                        <input
                            id="manualNotes"
                            type="text"
                            name="notes"
                            value="{{ old('notes') }}"
                            maxlength="1000"
                            class="form-control"
                            placeholder="Any symptoms, allergies, or preferences for the clinic nurse"
                        >
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Submit Appointment Request</button>
            </form>
        </section>

        <section class="panel panel-ai">
            <div class="panel-header">
                <div>
                    <div class="inline-badges">
                        <span class="badge badge-ai">Gemini AI Assistant</span>
                    </div>
                    <h2 class="panel-title" style="margin-top: 0.45rem;">Book with Natural Language</h2>
                    <p class="panel-subtitle">Describe who you want to see, when, and what symptoms or reason you have.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('patient.book.ai') }}" class="stack-form">
                @csrf
                <div class="form-group">
                    <label for="aiPrompt" class="form-label">Your Appointment Request</label>
                    <textarea
                        id="aiPrompt"
                        name="prompt"
                        rows="3"
                        required
                        class="form-control @error('prompt') is-invalid @enderror"
                        placeholder="Example: Book me with Dr. Santos tomorrow at 10:00 AM for a follow-up blood pressure check."
                    >{{ old('prompt') }}</textarea>
                    @error('prompt')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="ai-footer-bar">
                    <div class="prompt-examples">
                        <span class="text-xs text-muted">Try an example prompt:</span>
                        <div class="prompt-pill-row">
                            <button type="button" class="prompt-pill" data-fill-prompt="Book me for a general checkup tomorrow at 9:30 AM for an annual physical exam.">
                                General Checkup (Tomorrow 9:30 AM)
                            </button>
                            <button type="button" class="prompt-pill" data-fill-prompt="I need an internal medicine consultation tomorrow at 11:00 AM for a blood pressure check.">
                                Internal Medicine (Blood Pressure Check)
                            </button>
                            <button type="button" class="prompt-pill" data-fill-prompt="I need an OB-GYN prenatal consultation with Dr. Bautista this Friday at 2:00 PM.">
                                OB-GYN Prenatal (Fri 2 PM)
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-teal ai-submit-btn">
                        Parse &amp; Book via AI Assistant
                    </button>
                </div>
            </form>
        </section>
    </div>

    @include('partials.doctor-schedules', [
        'doctors' => $doctors,
        'daysOfWeek' => $daysOfWeek,
        'context' => 'patient',
    ])

    <section class="panel" style="margin-top: 1.5rem;">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">My Appointment History &amp; Status</h2>
                <p class="panel-subtitle">Track clinic approvals, AI-booked visits, and cancel upcoming appointments if needed.</p>
            </div>
        </div>

        @if ($appointments->isEmpty())
            <div class="empty-state">
                <p>You have no appointments yet. Use the AI Assistant or Manual Slot Booking above to schedule your first visit.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Date &amp; Time</th>
                            <th>Doctor</th>
                            <th>Reason &amp; Channel</th>
                            <th>Status</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointments as $appt)
                            <tr>
                                <td><strong>{{ $appt->appointment_code }}</strong></td>
                                <td>
                                    <div>{{ $appt->appointment_date?->format('M d, Y') }}</div>
                                    <small class="text-muted">{{ $appt->formatted_time }}</small>
                                </td>
                                <td>{{ $appt->doctor_name }}</td>
                                <td>
                                    <div>{{ $appt->reason_for_visit }}</div>
                                    <div class="inline-badges" style="margin-top: 0.25rem;">
                                        <span class="badge {{ $appt->isAiBooked() ? 'badge-ai' : 'badge-slate' }}">
                                            {{ $appt->booked_via_label }}
                                        </span>
                                        @if($appt->isUrgent())
                                            <span class="badge badge-urgent">URGENT</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="status-pill {{ $appt->status_badge_class }}">{{ $appt->status }}</span>
                                </td>
                                <td class="text-right">
                                    @if (in_array($appt->status, [\App\Models\Appointment::STATUS_PENDING, \App\Models\Appointment::STATUS_APPROVED], true))
                                        <form method="POST" action="{{ route('patient.appointments.cancel', $appt) }}" onsubmit="return confirm('Cancel appointment {{ $appt->appointment_code }}?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Cancel</button>
                                        </form>
                                    @else
                                        <span class="text-muted text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

@endsection
