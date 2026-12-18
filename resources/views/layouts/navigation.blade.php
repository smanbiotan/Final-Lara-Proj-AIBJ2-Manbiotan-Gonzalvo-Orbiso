<nav class="clinic-navbar" aria-label="Primary navigation">
    <div class="clinic-container clinic-navbar-inner">
        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="clinic-brand">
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
                <small>{{ auth()->user()->isPatient() ? 'Patient Portal & AI Booking' : 'Outpatient Operations' }}</small>
            </span>
        </a>

        <button type="button" class="clinic-nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="primaryNavMenu">
            <span class="sr-only">Toggle navigation</span>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div class="clinic-nav-menu" id="primaryNavMenu" data-nav-menu>
            <div class="clinic-nav-links">
                @if(auth()->user()->isPatient())
                    <a href="{{ route('patient.dashboard') }}" class="clinic-nav-link {{ request()->routeIs('patient.dashboard') ? 'is-active' : '' }}">
                        My Portal &amp; AI Booking
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="clinic-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('patients.index') }}" class="clinic-nav-link {{ request()->routeIs('patients.*') ? 'is-active' : '' }}">
                        Patients
                    </a>
                    <a href="{{ route('appointments.index') }}" class="clinic-nav-link {{ request()->routeIs('appointments.*') ? 'is-active' : '' }}">
                        Appointments
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="clinic-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                            Admin Analytics
                        </a>
                        <a href="{{ route('admin.doctor-availability.index') }}" class="clinic-nav-link {{ request()->routeIs('admin.doctor-availability.*') ? 'is-active' : '' }}">
                            Doctor Availability
                        </a>
                        <a href="{{ route('admin.staff.index') }}" class="clinic-nav-link {{ request()->routeIs('admin.staff.*') ? 'is-active' : '' }}">
                            Staff Accounts
                        </a>
                    @endif
                @endif
            </div>

            <div class="clinic-nav-user">
                <div class="clinic-user-meta">
                    <span class="clinic-user-name">{{ auth()->user()->name }}</span>
                    <span class="badge {{ auth()->user()->roleBadgeClass() }}">{{ auth()->user()->roleLabel() }}</span>
                </div>
                <a href="{{ route('profile.edit') }}" class="btn btn-ghost btn-sm">Account</a>
                <form method="POST" action="{{ route('logout') }}" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Log Out</button>
                </form>
            </div>
        </div>
    </div>
</nav>
