<x-app-layout>
    <x-slot name="title">Edit Appointment — {{ $appointment->appointment_code }}</x-slot>
    <x-slot name="header">
        <div class="breadcrumb">
            <a href="{{ route('appointments.index') }}">Appointments</a>
            <span class="breadcrumb-sep">/</span>
            <h1 class="topbar-title">Edit {{ $appointment->appointment_code }}</h1>
        </div>
    </x-slot>

    <div class="card card-body max-w-form">
        <div class="auth-row-between mb-5" style="border-bottom:1px solid var(--slate-200);padding-bottom:14px;">
            <div>
                <h2 class="card-title">Update Appointment Schedule</h2>
                <p class="card-subtitle">Code: <span class="text-mono text-semibold text-clinic">{{ $appointment->appointment_code }}</span></p>
            </div>
            <a href="{{ route('appointments.show', $appointment) }}" class="text-small text-semibold">View Details</a>
        </div>

        <form id="appointment-form" data-mode="edit" method="POST" action="{{ route('appointments.update', $appointment) }}" class="form-stack">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="patient_id" class="form-label">Patient <span class="required-mark">*</span></label>
                <select id="patient_id" name="patient_id" required class="form-control">
                    @foreach ($patients as $patient)
                        <option
                            value="{{ $patient->id }}"
                            data-code="{{ $patient->patient_code }}"
                            data-contact="{{ $patient->contact_number }}"
                            data-meta="{{ $patient->sex }} • {{ $patient->age }} yrs"
                            @selected((string) old('patient_id', $appointment->patient_id) === (string) $patient->id)
                        >
                            {{ $patient->last_name }}, {{ $patient->first_name }} ({{ $patient->patient_code }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('patient_id')" />

                <div id="selected-patient-preview" class="patient-preview-box hidden">
                    <div>
                        <span class="patient-preview-label">Patient Code</span>
                        <span id="preview-patient-code" class="text-mono text-bold">—</span>
                    </div>
                    <div>
                        <span class="patient-preview-label">Profile</span>
                        <span id="preview-patient-sex-age" class="text-semibold">—</span>
                    </div>
                    <div>
                        <span class="patient-preview-label">Contact</span>
                        <span id="preview-patient-contact" class="text-semibold">—</span>
                    </div>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="appointment_date" class="form-label">Appointment Date <span class="required-mark">*</span></label>
                    <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date', $appointment->appointment_date?->format('Y-m-d')) }}" required class="form-control">
                    <p id="appointment-date-feedback" class="form-feedback hidden"></p>
                    <x-input-error :messages="$errors->get('appointment_date')" />
                </div>

                <div class="form-group">
                    <label for="appointment_time" class="form-label">Appointment Time <span class="required-mark">*</span></label>
                    <input type="time" id="appointment_time" name="appointment_time" value="{{ old('appointment_time', $appointment->input_time) }}" required class="form-control">
                    <p id="appointment-time-feedback" class="form-feedback hidden"></p>
                    <x-input-error :messages="$errors->get('appointment_time')" />
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="doctor_name" class="form-label">Doctor / Healthcare Provider <span class="required-mark">*</span></label>
                    <select id="doctor_name" name="doctor_name" required class="form-control">
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor }}" @selected(old('doctor_name', $appointment->doctor_name) === $doctor)>{{ $doctor }}</option>
                        @endforeach
                        @if (! in_array($appointment->doctor_name, $doctors, true))
                            <option value="{{ $appointment->doctor_name }}" selected>{{ $appointment->doctor_name }}</option>
                        @endif
                    </select>
                    <x-input-error :messages="$errors->get('doctor_name')" />
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Status <span class="required-mark">*</span></label>
                    <select id="status" name="status" required class="form-control">
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" @selected(old('status', $appointment->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('status')" />
                </div>
            </div>

            <div class="form-group">
                <label for="reason_for_visit" class="form-label">Reason for Visit <span class="required-mark">*</span></label>
                <input type="text" id="reason_for_visit" name="reason_for_visit" value="{{ old('reason_for_visit', $appointment->reason_for_visit) }}" required class="form-control">
                <x-input-error :messages="$errors->get('reason_for_visit')" />
            </div>

            <div class="form-group">
                <label for="notes" class="form-label">Notes</label>
                <textarea id="notes" name="notes" rows="3" class="form-control">{{ old('notes', $appointment->notes) }}</textarea>
                <x-input-error :messages="$errors->get('notes')" />
            </div>

            <div class="form-actions">
                <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Appointment</button>
            </div>
        </form>
    </div>
</x-app-layout>
