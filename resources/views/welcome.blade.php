<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Clinic Appointment IMS') }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="landing-page">
    <header class="landing-header">
        <div class="landing-header-inner">
            <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:12px;text-decoration:none;">
                <x-application-logo />
                <span class="text-bold" style="font-size:15px;">Clinic Appointment IMS</span>
            </a>

            @auth
                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-primary">
                    Open Dashboard
                </a>
            @endauth
        </div>
    </header>

    <main class="landing-main">
        <div class="landing-hero">
            <div class="landing-hero-copy">
                <div class="landing-hero-brand">
                    <img
                        src="{{ asset('images/clinic-logo.png') }}"
                        alt="{{ config('app.name', 'Clinic Appointment IMS') }} Logo"
                        class="landing-hero-logo"
                    >
                </div>

                <span class="landing-kicker">BSIT Laravel Information Management System</span>
                <h1 class="landing-heading">
                    Streamlined Patient Records &amp; Clinic Scheduling
                </h1>
                <p class="landing-desc">
                    A secure, role-based web application for managing outpatient profiles, booking doctor appointments,
                    tracking consultation statuses, and monitoring clinic workload with real-time analytics.
                </p>
            </div>

            <div class="auth-card landing-auth-card">
                @auth
                    <span class="badge {{ Auth::user()->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
                        <span class="badge-dot"></span>
                        {{ Auth::user()->roleLabel() }}
                    </span>
                    <h2 class="auth-title mt-3">Welcome back, {{ Auth::user()->name }}</h2>
                    <p class="auth-subtitle">You are currently signed in to the Clinic Appointment Portal.</p>

                    <div class="form-stack">
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-primary btn-full">
                            Open Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-full">Sign Out</button>
                        </form>
                    </div>
                @else
                    <h2 class="auth-title">Sign In</h2>
                    <p class="auth-subtitle">Access the Clinic Appointment Management Portal.</p>

                    <x-auth-session-status :status="session('status')" />

                    @if (session('error'))
                        <div class="alert alert-error">
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="form-stack">
                        @csrf

                        <div class="form-group">
                            <x-input-label for="email" :value="__('Email Address')" />
                            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@clinic.local" />
                            <x-input-error :messages="$errors->get('email')" />
                        </div>

                        <div class="form-group">
                            <x-input-label for="password" :value="__('Password')" />
                            <div class="password-input-wrap">
                                <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
                                <button type="button" class="password-toggle-btn" data-toggle-password="password" aria-label="Show password" title="Show password">
                                    <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg class="icon-eye-off hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" />
                        </div>

                        <div class="auth-row-between">
                            <label for="remember_me" class="checkbox-label">
                                <input id="remember_me" type="checkbox" name="remember">
                                <span>{{ __('Remember me') }}</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a class="text-small text-semibold" href="{{ route('password.request') }}">
                                    {{ __('Forgot password?') }}
                                </a>
                            @endif
                        </div>

                        <x-primary-button class="btn-full">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </form>

                    <div class="auth-divider">Or continue with</div>

                    <a href="{{ route('auth.google.redirect') }}" class="btn btn-google">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27h-11.3v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                            <path fill="#34A853" d="M12.255 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96h-3.98v3.09C3.515 21.3 7.565 24 12.255 24z"/>
                            <path fill="#FBBC05" d="M5.525 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62h-3.98a11.86 11.86 0 000 10.76l3.98-3.09z"/>
                            <path fill="#EA4335" d="M12.255 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C18.205 1.19 15.495 0 12.255 0c-4.69 0-8.74 2.7-10.71 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                        </svg>
                        <span>Continue with Google</span>
                    </a>

                    <p class="auth-footer-note">
                        Need a staff account?
                        <a href="{{ route('register') }}" class="text-semibold">Register as Clinic Staff</a>
                    </p>
                @endauth
            </div>
        </div>
    </main>

    <footer class="landing-footer">
        Clinic Appointment Information Management System — Sherwin Alvin Manbiotan • Gerald EJ Gonzalvo • Anthony Josh Orbiso
    </footer>
</body>
</html>
