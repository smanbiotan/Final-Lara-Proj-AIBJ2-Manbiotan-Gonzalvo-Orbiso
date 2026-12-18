<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Appointment Management Controller (Transaction Module)
 * Owned by Member 3 — Anthony Josh Orbiso.
 * Linked to Patient via Eloquent BelongsTo relationship; deletion is Admin-only.
 */
class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Appointment::class);

        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $date = $request->string('date')->toString();

        $appointments = Appointment::with('patient')
            ->search($search)
            ->status($status)
            ->onDate($date)
            ->orderByDesc('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10)
            ->withQueryString();

        $statusCounts = [
            'all' => Appointment::count(),
            Appointment::STATUS_PENDING => Appointment::where('status', Appointment::STATUS_PENDING)->count(),
            Appointment::STATUS_APPROVED => Appointment::where('status', Appointment::STATUS_APPROVED)->count(),
            Appointment::STATUS_COMPLETED => Appointment::where('status', Appointment::STATUS_COMPLETED)->count(),
            Appointment::STATUS_CANCELLED => Appointment::where('status', Appointment::STATUS_CANCELLED)->count(),
        ];

        $statuses = Appointment::STATUSES;

        return view('appointments.index', compact(
            'appointments',
            'search',
            'status',
            'date',
            'statuses',
            'statusCounts'
        ));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Appointment::class);

        $patients = Patient::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $doctors = Appointment::DOCTORS;
        $statuses = Appointment::STATUSES;
        $selectedPatientId = $request->integer('patient_id') ?: null;

        return view('appointments.create', compact(
            'patients',
            'doctors',
            'statuses',
            'selectedPatientId'
        ));
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Appointment::class);

        $appointment = Appointment::create($request->validated());
        $appointment->load('patient');

        return redirect()->route('appointments.show', $appointment)
            ->with('success', "Appointment {$appointment->appointment_code} for {$appointment->patient->full_name} has been scheduled.");
    }

    public function show(Appointment $appointment): View
    {
        $this->authorize('view', $appointment);

        $appointment->load('patient');
        $statuses = Appointment::STATUSES;

        return view('appointments.show', compact('appointment', 'statuses'));
    }

    public function edit(Appointment $appointment): View
    {
        $this->authorize('update', $appointment);

        $appointment->load('patient');
        $patients = Patient::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $doctors = Appointment::DOCTORS;
        $statuses = Appointment::STATUSES;

        return view('appointments.edit', compact(
            'appointment',
            'patients',
            'doctors',
            'statuses'
        ));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        $this->authorize('update', $appointment);

        $appointment->update($request->validated());

        return redirect()->route('appointments.show', $appointment)
            ->with('success', "Appointment {$appointment->appointment_code} has been updated.");
    }

    /**
     * Quick status transition endpoint for authorized Admin & Staff users.
     */
    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorize('update', $appointment);

        $validated = $request->validate([
            'status' => ['required', Rule::in(Appointment::STATUSES)],
        ]);

        $appointment->update(['status' => $validated['status']]);

        return back()->with(
            'success',
            "Appointment {$appointment->appointment_code} status updated to {$appointment->status}."
        );
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $this->authorize('delete', $appointment);

        $code = $appointment->appointment_code;
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', "Appointment {$code} has been deleted.");
    }
}
