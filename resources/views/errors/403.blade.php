<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Unauthorized — {{ config('app.name', 'Clinic Appointment IMS') }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="error-page">
    <div class="card error-card">
        <div class="error-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
            </svg>
        </div>
        <p class="text-xs text-bold text-danger" style="text-transform:uppercase;letter-spacing:0.06em;">Error 403 — Forbidden</p>
        <h1 style="font-size:22px;font-weight:800;margin-top:6px;color:var(--slate-900);">Administrator Access Required</h1>
        <p class="text-muted mt-2">
            {{ $exception->getMessage() ?: 'Your current account role does not have permission to view this page or perform this action.' }}
        </p>
        <div class="mt-6">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Return to Dashboard</a>
        </div>
    </div>
</body>
</html>
