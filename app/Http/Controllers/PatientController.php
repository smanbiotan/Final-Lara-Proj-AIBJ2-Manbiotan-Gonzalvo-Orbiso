<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Patient Management Controller (Main Records Module)
 * Owned by Member 2 — Gerald EJ Gonzalvo.
 * Uses Eloquent exclusively; deletion is restricted to Admin users and blocks orphaning appointments.
 */
class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Patient::class);

        $search = $request->string('search')->toString();
        $sex = $request->string('sex')->toString();

        $patients = Patient::withCount('appointments')
            ->search($search)
            ->filterSex($sex)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $sexOptions = Patient::SEX_OPTIONS;

        if ($request->ajax()) {
            return view('patients.partials.table', compact('patients', 'search', 'sex'));
        }

        return view('patients.index', compact('patients', 'search', 'sex', 'sexOptions'));
    }

    public function create(): View
    {
        $this->authorize('create', Patient::class);

        $sexOptions = Patient::SEX_OPTIONS;

        return view('patients.create', compact('sexOptions'));
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        $this->authorize('create', Patient::class);

        $patient = Patient::create($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', "Patient {$patient->full_name} ({$patient->patient_code}) has been registered successfully.");
    }

    public function show(Patient $patient): View
    {
        $this->authorize('view', $patient);

        $patient->load([
            'appointments' => fn ($query) => $query
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_time'),
        ]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient): View
    {
        $this->authorize('update', $patient);

        $sexOptions = Patient::SEX_OPTIONS;

        return view('patients.edit', compact('patient', 'sexOptions'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {
        $this->authorize('update', $patient);

        $patient->update($request->validated());

        return redirect()->route('patients.show', $patient)
            ->with('success', "Patient record for {$patient->full_name} ({$patient->patient_code}) has been updated.");
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        $this->authorize('delete', $patient);

        // Safe deletion strategy: prevent deleting patients who have linked appointments
        // so appointment records are never silently orphaned (also enforced via DB ON DELETE RESTRICT).
        if ($patient->appointments()->exists()) {
            $count = $patient->appointments()->count();

            return redirect()->route('patients.index')
                ->with(
                    'error',
                    "Cannot delete {$patient->full_name} ({$patient->patient_code}) because this patient has {$count} linked appointment(s). Remove or reassign those appointments first."
                );
        }

        $label = "{$patient->full_name} ({$patient->patient_code})";
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', "Patient record {$label} has been deleted.");
    }
}
