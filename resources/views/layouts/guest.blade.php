<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In — Clinic Appointment IMS')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=202612">
    <script src="{{ asset('js/app.js') }}?v=202612" defer></script>
</head>
<body class="guest-body">
    <div class="guest-shell">
        <div class="guest-brand">
            <a href="{{ route('home') }}" class="clinic-brand">
                @if(file_exists(public_path('images/clinic-logo.png')))
                    <img src="{{ asset('images/clinic-logo.png') }}" alt="Clinic Logo" class="clinic-brand-logo" width="38" height="38">
                @else
                    <span class="clinic-brand-mark" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                    </span>
                @endif
                <span class="clinic-brand-text">
                    <strong>Clinic Appointment IMS</strong>
                    <small>Outpatient Scheduling &amp; AI Portal</small>
                </span>
            </a>
        </div>

        <div class="guest-card">
            @yield('content')
            {{ $slot ?? '' }}
        </div>

        <p class="guest-footnote">
            Three Heads, One Repo · IT 110 Final Project · Role-Based Access (Admin · Staff · Patient)
        </p>
    </div>
</body>
</html>
