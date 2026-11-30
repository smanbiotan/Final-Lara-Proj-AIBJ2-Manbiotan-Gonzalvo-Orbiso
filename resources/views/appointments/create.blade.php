<x-app-layout>
    <x-slot name="title">Schedule Appointment</x-slot>
    <x-slot name="header">
        <div class="breadcrumb">
            <a href="{{ route('appointments.index') }}">Appointments</a>
            <span class="breadcrumb-sep">/</span>
            <h1 class="topbar-title">Schedule New Appointment</h1>
        </div>
    </x-slot>

    <div class="card card-body max-w-form">
        <div class="mb-5" style="border-bottom:1px solid var(--slate-200);padding-bottom:14px;">
            <h2 class="card-title">Appointment Details</h2>
            <p class="card-subtitle">Select an existing patient, provider, and date/time slot. Double-booking for the same provider and slot is prevented automatically.</p>
        </div>

        @if ($patients->isEmpty())
            <div class="alert alert-warning">
                <div>
                    <p class="text-bold">No patients registered yet.</p>
                    <p class="mt-1">Please register a patient first before creating an appointment.</p>
                    <div class="mt-3">
                        <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm">Register Patient</a>
                    </div>
                </div>
            </div>
        @else
            <form id="appointment-form" data-mode="create" method="POST" action="{{ route('appointments.store') }}" class="form-stack">
                @csrf

                <div class="form-group">
                    <label for="patient_id" class="form-label">Select Patient <span class="required-mark">*</span></label>
                    <select id="patient_id" name="patient_id" required class="form-control">
                        <option value="">Choose an existing patient...</option>
                        @foreach ($patients as $patient)
                            <option
                                value="{{ $patient->id }}"
                                data-code="{{ $patient->patient_code }}"
                                data-contact="{{ $patient->contact_number }}"
                                data-meta="{{ $patient->sex }} • {{ $patient->age }} yrs"
                                @selected((string) old('patient_id', $selectedPatientId) === (string) $patient->id)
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
                        <input type="date" id="appointment_date" name="appointment_date" value="{{ old('appointment_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required class="form-control">
                        <p id="appointment-date-feedback" class="form-feedback hidden"></p>
                        <x-input-error :messages="$errors->get('appointment_date')" />
                    </div>

                    <div class="form-group">
                        <label for="appointment_time" class="form-label">Appointment Time <span class="required-mark">*</span></label>
                        <input type="time" id="appointment_time" name="appointment_time" value="{{ old('appointment_time', '09:00') }}" required class="form-control">
                        <p id="appointment-time-feedback" class="form-feedback hidden"></p>
                        <x-input-error :messages="$errors->get('appointment_time')" />
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="doctor_name" class="form-label">Doctor / Healthcare Provider <span class="required-mark">*</span></label>
                        <select id="doctor_name" name="doctor_name" required class="form-control">
                            <option value="">Select provider...</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor }}" @selected(old('doctor_name') === $doctor)>{{ $doctor }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('doctor_name')" />
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Initial Status <span class="required-mark">*</span></label>
                        <select id="status" name="status" required class="form-control">
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" @selected(old('status', 'Pending') === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" />
                    </div>
                </div>

                <div class="form-group">
                    <label for="reason_for_visit" class="form-label">Reason for Visit <span class="required-mark">*</span></label>
                    <input type="text" id="reason_for_visit" name="reason_for_visit" value="{{ old('reason_for_visit') }}" required placeholder="e.g. General Consultation, Blood Pressure Follow-up" class="form-control">
                    <x-input-error :messages="$errors->get('reason_for_visit')" />
                </div>

                <div class="form-group">
                    <label for="notes" class="form-label">Clinical / Scheduling Notes <span class="optional-mark">(optional)</span></label>
                    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Special instructions, lab results to bring, etc.">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" />
                </div>

                <div class="form-actions">
                    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Appointment</button>
                </div>
            </form>
        @endif
    </div>
</x-app-layout>
