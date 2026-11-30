<x-app-layout>
    <x-slot name="title">Edit Patient — {{ $patient->patient_code }}</x-slot>
    <x-slot name="header">
        <div class="breadcrumb">
            <a href="{{ route('patients.index') }}">Patients</a>
            <span class="breadcrumb-sep">/</span>
            <h1 class="topbar-title">Edit {{ $patient->full_name }}</h1>
        </div>
    </x-slot>

    <div class="card card-body max-w-form">
        <div class="auth-row-between mb-5" style="border-bottom:1px solid var(--slate-200);padding-bottom:14px;">
            <div>
                <h2 class="card-title">Update Patient Profile</h2>
                <p class="card-subtitle">Patient ID: <span class="text-mono text-semibold text-clinic">{{ $patient->patient_code }}</span></p>
            </div>
            <a href="{{ route('patients.show', $patient) }}" class="text-small text-semibold">View Profile</a>
        </div>

        <form method="POST" action="{{ route('patients.update', $patient) }}" class="form-stack">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="first_name" class="form-label">First Name <span class="required-mark">*</span></label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $patient->first_name) }}" required class="form-control">
                    <x-input-error :messages="$errors->get('first_name')" />
                </div>

                <div class="form-group">
                    <label for="last_name" class="form-label">Last Name <span class="required-mark">*</span></label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $patient->last_name) }}" required class="form-control">
                    <x-input-error :messages="$errors->get('last_name')" />
                </div>

                <div class="form-group">
                    <label for="date_of_birth" class="form-label">Date of Birth <span class="required-mark">*</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required class="form-control">
                    <x-input-error :messages="$errors->get('date_of_birth')" />
                </div>

                <div class="form-group">
                    <label for="sex" class="form-label">Sex <span class="required-mark">*</span></label>
                    <select id="sex" name="sex" required class="form-control">
                        @foreach ($sexOptions as $option)
                            <option value="{{ $option }}" @selected(old('sex', $patient->sex) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('sex')" />
                </div>

                <div class="form-group">
                    <label for="contact_number" class="form-label">Contact Number <span class="required-mark">*</span></label>
                    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', $patient->contact_number) }}" required class="form-control">
                    <x-input-error :messages="$errors->get('contact_number')" />
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address <span class="optional-mark">(optional)</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $patient->email) }}" class="form-control">
                    <x-input-error :messages="$errors->get('email')" />
                </div>
            </div>

            <div class="form-group">
                <label for="address" class="form-label">Home Address <span class="required-mark">*</span></label>
                <textarea id="address" name="address" rows="2" required class="form-control">{{ old('address', $patient->address) }}</textarea>
                <x-input-error :messages="$errors->get('address')" />
            </div>

            <div class="form-section-divider">
                <h3 class="text-bold mb-3">Emergency Contact</h3>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="emergency_contact_name" class="form-label">Contact Person Name</label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}" class="form-control">
                        <x-input-error :messages="$errors->get('emergency_contact_name')" />
                    </div>
                    <div class="form-group">
                        <label for="emergency_contact_number" class="form-label">Contact Person Phone</label>
                        <input type="text" id="emergency_contact_number" name="emergency_contact_number" value="{{ old('emergency_contact_number', $patient->emergency_contact_number) }}" class="form-control">
                        <x-input-error :messages="$errors->get('emergency_contact_number')" />
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Patient Record</button>
            </div>
        </form>
    </div>
</x-app-layout>
