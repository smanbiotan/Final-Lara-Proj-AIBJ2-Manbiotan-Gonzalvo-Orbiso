<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', isset($title) ? $title . ' — Clinic Appointment IMS' : 'Clinic Appointment IMS')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=202612">
    @if (file_exists(public_path('js/chart.umd.js')))
        <script src="{{ asset('js/chart.umd.js') }}" defer></script>
    @else
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
    @endif
    <script src="{{ asset('js/app.js') }}?v=202612" defer></script>
    @stack('head')
</head>
<body class="clinic-body">
    @include('layouts.navigation')

    <main class="clinic-main">
        <div class="clinic-container">
            <x-flash-messages />

            @isset($header)
                <div class="x-slot-header">
                    {{ $header }}
                </div>
            @endisset

            @hasSection('page-header')
                <header class="page-header">
                    <div>
                        <h1 class="page-title">@yield('page-title')</h1>
                        @hasSection('page-subtitle')
                            <p class="page-subtitle">@yield('page-subtitle')</p>
                        @endif
                    </div>
                    @hasSection('page-actions')
                        <div class="page-actions">
                            @yield('page-actions')
                        </div>
                    @endif
                </header>
            @endif

            @yield('content')
            {{ $slot ?? '' }}
        </div>
    </main>

    <footer class="clinic-footer">
        <div class="clinic-container clinic-footer-inner">
            <span><strong>Clinic Appointment IMS</strong> — Three-Role Outpatient Portal &amp; AI Scheduling</span>
            <span>Developed by <strong>Three Heads, One Repo</strong> · BSIT IT 110</span>
        </div>
    </footer>

    <x-delete-modal />
    @stack('scripts')
</body>
</html>
