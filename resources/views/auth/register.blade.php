@extends('layouts.guest')

@section('title', 'Patient Registration — Clinic Appointment IMS')

@section('content')
    <div class="auth-header">
        <h1 class="auth-title">Create Patient Account</h1>
        <p class="auth-subtitle">Register as a Patient to book appointments manually or with our Gemini AI Assistant.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="stack-form">
        @csrf

        <div class="form-grid-2">
            <div class="form-group">
                <label for="first_name" class="form-label">First Name <span class="req">*</span></label>
                <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" required autofocus class="form-control @error('first_name') is-invalid @enderror" placeholder="Elena">
                @error('first_name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="last_name" class="form-label">Last Name <span class="req">*</span></label>
                <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required class="form-control @error('last_name') is-invalid @enderror" placeholder="Villanueva">
                @error('last_name') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', '1998-01-15') }}" max="{{ now()->toDateString() }}" class="form-control @error('date_of_birth') is-invalid @enderror">
                @error('date_of_birth') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="sex" class="form-label">Sex</label>
                <select id="sex" name="sex" class="form-control @error('sex') is-invalid @enderror">
                    @foreach($sexOptions as $option)
                        <option value="{{ $option }}" @selected(old('sex', 'Female') === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @error('sex') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="contact_number" class="form-label">Mobile Number</label>
                <input id="contact_number" type="text" name="contact_number" value="{{ old('contact_number') }}" class="form-control @error('contact_number') is-invalid @enderror" placeholder="0917-555-0199">
                @error('contact_number') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Address <span class="req">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="form-control @error('email') is-invalid @enderror" placeholder="elena@example.com">
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Home Address</label>
            <input id="address" type="text" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" placeholder="Brgy. Villa Kananga, Butuan City">
            @error('address') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="password" class="form-label">Password <span class="req">*</span></label>
                <div class="password-input-wrap">
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 characters">
                    <button type="button" class="password-toggle-btn" data-toggle-password="password" aria-label="Show password" aria-pressed="false" title="Show/Hide password">
                        <svg class="icon-eye" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="icon-eye-off hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
                @error('password') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirm Password <span class="req">*</span></label>
                <div class="password-input-wrap">
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-control" placeholder="Repeat password">
                    <button type="button" class="password-toggle-btn" data-toggle-password="password_confirmation" aria-label="Show confirm password" aria-pressed="false" title="Show/Hide password">
                        <svg class="icon-eye" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="icon-eye-off hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Register Patient Account</button>
    </form>

    <div class="auth-divider"><span>or sign up with</span></div>

    <a href="{{ route('auth.google.redirect') }}" class="btn btn-google btn-block">
        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
            <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
        </svg>
        Continue with Google
    </a>

    <p class="auth-switch">
        Already have an account? <a href="{{ route('login') }}" class="form-link">Sign in here</a>
    </p>
@endsection
