<x-app-layout>
    <x-slot name="title">Patients</x-slot>
    <x-slot name="header">
        <h1 class="topbar-title">Patient Management</h1>
    </x-slot>

    <div class="card toolbar-card">
        <form id="patient-search-form" method="GET" action="{{ route('patients.index') }}" class="toolbar-form toolbar-form-patients">
            <div class="form-group">
                <label for="patient-search-input" class="form-label">Search Patients (Live)</label>
                <div class="input-with-spinner">
                    <input
                        type="text"
                        id="patient-search-input"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search by Patient ID, name, contact, or email..."
                        class="form-control"
                        autocomplete="off"
                    >
                    <div id="patient-search-spinner" class="search-spinner hidden" aria-hidden="true"></div>
                </div>
            </div>

            <div class="form-group">
                <label for="patient-sex-filter" class="form-label">Filter by Sex</label>
                <select id="patient-sex-filter" name="sex" class="form-control">
                    <option value="">All Options</option>
                    @foreach ($sexOptions as $option)
                        <option value="{{ $option }}" @selected($sex === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="toolbar-actions">
            @if ($search || $sex)
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">Reset</a>
            @endif
            <a href="{{ route('patients.create') }}" class="btn btn-primary">+ Register Patient</a>
        </div>
    </div>

    <div id="patient-table-container">
        @include('patients.partials.table', ['patients' => $patients, 'search' => $search, 'sex' => $sex])
    </div>
</x-app-layout>
