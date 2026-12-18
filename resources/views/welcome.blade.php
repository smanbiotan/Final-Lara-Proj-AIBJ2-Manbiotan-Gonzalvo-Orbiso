<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinic Appointment Information Management System</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=202612">
</head>
<body class="welcome-body">
    <header class="welcome-nav">
        <div class="clinic-container welcome-nav-inner">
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
                    <small>Three-Role AI Scheduling Platform</small>
                </span>
            </a>

            <div class="welcome-nav-actions">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary">
                        Open {{ auth()->user()->roleLabel() }} Workspace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Patient Registration</a>
                @endauth
            </div>
        </div>
    </header>

    <section class="welcome-hero">
        <div class="clinic-container welcome-hero-grid welcome-hero-single">
            <div>
                <span class="hero-eyebrow">Outpatient Clinic Information Management System</span>
                <h1 class="hero-title">Smart patient scheduling powered by Gemini AI &amp; real-time doctor availability.</h1>
                <p class="hero-copy">
                    A role-based healthcare operations platform built for Admins, Clinic Staff, and Patients — featuring natural-language AI appointment booking, urgency triage, live slot verification, and conflict-free provider schedules.
                </p>

                <div class="hero-cta-row">
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary btn-lg">Go to My Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Sign In to Portal</a>
                        <a href="{{ route('register') }}" class="btn btn-outline btn-lg">Register as Patient</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="welcome-roles">
        <div class="clinic-container">
            <h2 class="section-heading">Three Dedicated Role Workspaces</h2>
            <div class="role-cards-grid">
                <article class="panel role-card">
                    <span class="badge badge-admin">Administrator</span>
                    <h3>Full System &amp; Availability Control</h3>
                    <p>Configure weekly duty schedules per doctor, block specific dates or hours, monitor Chart.js analytics, manage staff accounts, and govern all patient and appointment records.</p>
                </article>

                <article class="panel role-card">
                    <span class="badge badge-staff">Clinic Staff</span>
                    <h3>Front-Desk Triage &amp; Patient Intake</h3>
                    <p>Register walk-in patients, inspect urgent AI-flagged requests first, approve or reschedule appointments, and maintain daily outpatient flow.</p>
                </article>

                <article class="panel role-card">
                    <span class="badge badge-patient">Patient</span>
                    <h3>Self-Service &amp; AI Appointment Portal</h3>
                    <p>Book appointments via conversational AI prompts or interactive slot selection, track approval status in real time, and update personal contact details.</p>
                </article>
            </div>
        </div>
    </section>

    <footer class="clinic-footer">
        <div class="clinic-container clinic-footer-inner">
            <span><strong>Clinic Appointment IMS</strong> · Laravel 12 + MySQL + Gemini AI + Socialite</span>
            <span>Group: <strong>Three Heads, One Repo</strong></span>
        </div>
    </footer>
</body>
</html>
