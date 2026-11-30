<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name', 'Clinic Appointment IMS') }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @if (file_exists(public_path('js/chart.umd.js')))
        <script src="{{ asset('js/chart.umd.js') }}" defer></script>
    @else
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
    @endif
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <div class="app-shell">
        <div id="sidebar-backdrop" class="sidebar-backdrop"></div>

        <aside class="sidebar">
            @include('layouts.navigation')
        </aside>

        <div class="app-main">
            <header class="topbar">
                <div class="topbar-left">
                    <button type="button" id="mobile-sidebar-toggle" class="icon-btn mobile-menu-btn" aria-label="Toggle navigation menu">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    @isset($header)
                        {{ $header }}
                    @endisset
                </div>

                <div class="topbar-right">
                    <span class="badge {{ Auth::user()->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
                        <span class="badge-dot"></span>
                        {{ Auth::user()->roleLabel() }}
                    </span>
                    <span class="topbar-user-name text-semibold">{{ Auth::user()->name }}</span>
                </div>
            </header>

            <main class="page-content">
                <x-flash-messages />
                {{ $slot }}
            </main>

            <footer class="app-footer">
                <div class="app-footer-inner">
                    <p>&copy; {{ date('Y') }} Clinic Appointment Information Management System — BSIT Final Project</p>
                    <p>Group: Manbiotan • Gonzalvo • Orbiso</p>
                </div>
            </footer>
        </div>
    </div>

    <x-delete-modal />
</body>
</html>
