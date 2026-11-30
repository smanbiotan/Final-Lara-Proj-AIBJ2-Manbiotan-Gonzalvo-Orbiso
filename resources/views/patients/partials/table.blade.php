<div class="card">
    <div class="table-meta-bar">
        <span>Showing <strong>{{ $patients->firstItem() ?? 0 }}</strong> to <strong>{{ $patients->lastItem() ?? 0 }}</strong> of <strong>{{ $patients->total() }}</strong> patient record(s)</span>
        @if (! Auth::user()->isAdmin())
            <span>Delete action restricted to Administrators</span>
        @endif
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Patient ID</th>
                    <th>Full Name</th>
                    <th>Sex / Age</th>
                    <th>Contact</th>
                    <th>Appointments</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td class="whitespace-nowrap">
                            <span class="code-tag">{{ $patient->patient_code }}</span>
                        </td>
                        <td>
                            <a href="{{ route('patients.show', $patient) }}" class="text-bold">
                                {{ $patient->full_name }}
                            </a>
                            @if ($patient->email)
                                <p class="text-small text-muted">{{ $patient->email }}</p>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            <p>{{ $patient->sex }}</p>
                            <p class="text-small text-muted">{{ $patient->age }} yrs ({{ $patient->date_of_birth->format('M d, Y') }})</p>
                        </td>
                        <td class="whitespace-nowrap">{{ $patient->contact_number }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge badge-staff">
                                {{ $patient->appointments_count }} {{ \Illuminate\Support\Str::plural('visit', $patient->appointments_count) }}
                            </span>
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <div class="table-actions">
                                <a href="{{ route('patients.show', $patient) }}" class="action-link action-view">View</a>
                                <a href="{{ route('patients.edit', $patient) }}" class="action-link action-edit">Edit</a>
                                @can('delete', $patient)
                                    <button
                                        type="button"
                                        data-delete-trigger
                                        data-delete-url="{{ route('patients.destroy', $patient) }}"
                                        data-delete-name="{{ $patient->full_name }} ({{ $patient->patient_code }})"
                                        data-delete-type="Patient Record"
                                        class="action-link action-delete"
                                    >
                                        Delete
                                    </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            <p class="empty-state-title">No patients matched your search criteria.</p>
                            <p class="text-small">Try clearing the filter or register a new patient.</p>
                            <div class="mt-4">
                                <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm">Register New Patient</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($patients->hasPages())
        <div class="pagination-wrapper">
            {{ $patients->links() }}
        </div>
    @endif
</div>
