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
<body>
    <div class="guest-page">
        <a href="{{ route('home') }}" class="guest-brand">
            <x-application-logo class="brand-logo-lg" />
            <div>
                <p class="guest-brand-title">Clinic Appointment IMS</p>
                <p class="guest-brand-sub">Patient Records &amp; Scheduling Portal</p>
            </div>
        </a>

        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
