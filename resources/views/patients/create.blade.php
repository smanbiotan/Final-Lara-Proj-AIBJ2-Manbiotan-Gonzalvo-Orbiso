<x-app-layout>
    <x-slot name="title">Register Patient</x-slot>
    <x-slot name="header">
        <div class="breadcrumb">
            <a href="{{ route('patients.index') }}">Patients</a>
            <span class="breadcrumb-sep">/</span>
            <h1 class="topbar-title">Register New Patient</h1>
        </div>
    </x-slot>

    <div class="card card-body max-w-form">
        <div class="mb-5" style="border-bottom:1px solid var(--slate-200);padding-bottom:14px;">
            <h2 class="card-title">Patient Information Form</h2>
            <p class="card-subtitle">A unique Patient ID (e.g., PAT-0013) will be generated automatically upon saving.</p>
        </div>

        <form method="POST" action="{{ route('patients.store') }}" class="form-stack">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="first_name" class="form-label">First Name <span class="required-mark">*</span></label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required class="form-control">
                    <x-input-error :messages="$errors->get('first_name')" />
                </div>

                <div class="form-group">
                    <label for="last_name" class="form-label">Last Name <span class="required-mark">*</span></label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required class="form-control">
                    <x-input-error :messages="$errors->get('last_name')" />
                </div>

                <div class="form-group">
                    <label for="date_of_birth" class="form-label">Date of Birth <span class="required-mark">*</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" max="{{ date('Y-m-d') }}" required class="form-control">
                    <x-input-error :messages="$errors->get('date_of_birth')" />
                </div>

                <div class="form-group">
                    <label for="sex" class="form-label">Sex <span class="required-mark">*</span></label>
                    <select id="sex" name="sex" required class="form-control">
                        <option value="">Select option...</option>
                        @foreach ($sexOptions as $option)
                            <option value="{{ $option }}" @selected(old('sex') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('sex')" />
                </div>

                <div class="form-group">
                    <label for="contact_number" class="form-label">Contact Number <span class="required-mark">*</span></label>
                    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" required placeholder="09171234567" class="form-control">
                    <x-input-error :messages="$errors->get('contact_number')" />
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address <span class="optional-mark">(optional)</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="patient@example.com" class="form-control">
                    <x-input-error :messages="$errors->get('email')" />
                </div>
            </div>

            <div class="form-group">
                <label for="address" class="form-label">Home Address <span class="required-mark">*</span></label>
                <textarea id="address" name="address" rows="2" required class="form-control" placeholder="Street, Barangay, City">{{ old('address') }}</textarea>
                <x-input-error :messages="$errors->get('address')" />
            </div>

            <div class="form-section-divider">
                <h3 class="text-bold mb-3">Emergency Contact <span class="optional-mark">(optional)</span></h3>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="emergency_contact_name" class="form-label">Contact Person Name</label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}" class="form-control">
                        <x-input-error :messages="$errors->get('emergency_contact_name')" />
                    </div>
                    <div class="form-group">
                        <label for="emergency_contact_number" class="form-label">Contact Person Phone</label>
                        <input type="text" id="emergency_contact_number" name="emergency_contact_number" value="{{ old('emergency_contact_number') }}" placeholder="09179876543" class="form-control">
                        <x-input-error :messages="$errors->get('emergency_contact_number')" />
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Patient Record</button>
            </div>
        </form>
    </div>
</x-app-layout>
