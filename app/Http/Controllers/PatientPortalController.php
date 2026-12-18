<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\AvailabilityService;
use App\Services\GeminiAppointmentParserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientPortalController extends Controller
{
    public function __construct(
        private readonly AvailabilityService $availabilityService,
        private readonly GeminiAppointmentParserService $aiParser
    ) {}

    public function index(Request $request): View
    {
        $patient = $this->resolvePatientProfile($request);

        $appointments = $patient->appointments()
            ->with('doctor')
            ->orderByDesc('appointment_date')
            ->orderByDesc('appointment_time')
            ->get();

        $stats = [
            'total' => $appointments->count(),
            'pending' => $appointments->where('status', Appointment::STATUS_PENDING)->count(),
            'approved' => $appointments->where('status', Appointment::STATUS_APPROVED)->count(),
            'completed' => $appointments->where('status', Appointment::STATUS_COMPLETED)->count(),
        ];

        $doctors = Doctor::with([
            'schedules',
            'unavailabilities' => fn ($q) => $q->whereDate('unavailable_date', '>=', now()->toDateString())
                ->orderBy('unavailable_date'),
        ])
            ->where('is_active', true)
            ->orderByRaw("CASE specialty WHEN 'General Medicine' THEN 1 WHEN 'Internal Medicine' THEN 2 WHEN 'OB-GYN' THEN 3 ELSE 4 END")
            ->orderBy('id')
            ->get();

        $daysOfWeek = Doctor::DAYS_OF_WEEK;
        $sexOptions = Patient::SEX_OPTIONS;
        $geminiConfigured = ! empty(config('services.gemini.api_key'));

        return view('patient.portal', compact(
            'patient',
            'appointments',
            'stats',
            'doctors',
            'daysOfWeek',
            'sexOptions',
            'geminiConfigured'
        ));
    }

    public function slotsPreview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'date' => ['required', 'date'],
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);
        $payload = $this->availabilityService->getAvailableSlots($doctor, $validated['date']);

        return response()->json($payload);
    }

    public function bookManual(Request $request): RedirectResponse
    {
        $patient = $this->resolvePatientProfile($request);

        $validated = $request->validate([
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'reason_for_visit' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'appointment_date.after_or_equal' => 'Please choose today or a future date.',
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        $check = $this->availabilityService->isSlotAvailable(
            $doctor,
            $validated['appointment_date'],
            $validated['appointment_time']
        );

        if (! $check['available']) {
            $alternatives = $this->availabilityService->suggestAlternatives(
                $doctor,
                $validated['appointment_date'],
                $validated['appointment_time']
            );

            return redirect()->route('patient.dashboard')
                ->withInput()
                ->with('error', $check['reason'])
                ->with('slot_alternatives', $alternatives)
                ->with('slot_alternatives_reason', $validated['reason_for_visit']);
        }

        $urgency = $this->aiParser->detectUrgency(
            $validated['reason_for_visit'] . ' ' . ($validated['notes'] ?? '')
        );

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'doctor_name' => $doctor->display_name,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'reason_for_visit' => $validated['reason_for_visit'],
            'status' => Appointment::STATUS_PENDING,
            'urgency' => $urgency,
            'booked_via' => Appointment::BOOKED_VIA_PATIENT_MANUAL,
            'notes' => $validated['notes'] ?? null,
        ]);

        $urgentNote = $appointment->isUrgent()
            ? ' Flagged as URGENT for priority clinic review.'
            : '';

        return redirect()->route('patient.dashboard')
            ->with(
                'success',
                "Appointment {$appointment->appointment_code} with {$doctor->name} on {$appointment->appointment_date->format('M d, Y')} at {$appointment->formatted_time} is Pending clinic approval.{$urgentNote}"
            );
    }

    public function bookWithAi(Request $request): RedirectResponse
    {
        $patient = $this->resolvePatientProfile($request);

        $validated = $request->validate([
            'prompt' => ['required', 'string', 'min:6', 'max:600'],
        ], [
            'prompt.required' => 'Please describe the doctor, preferred date/time, and reason for your visit.',
            'prompt.min' => 'Please write a short sentence (at least 6 characters) describing your appointment request.',
        ]);

        $doctors = Doctor::where('is_active', true)->orderBy('id')->get();
        if ($doctors->isEmpty()) {
            return redirect()->route('patient.dashboard')
                ->with('error', 'No active clinic doctors are configured yet. Please contact the clinic front desk.');
        }

        $parsed = $this->aiParser->parse($validated['prompt'], $doctors);
        $doctor = $this->availabilityService->findDoctorByHint(
            $parsed['doctor_hint'],
            $parsed['specialty_hint'],
            $doctors,
            $parsed['appointment_date'],
            $parsed['appointment_time']
        );

        if (! $doctor) {
            return redirect()->route('patient.dashboard')
                ->withInput()
                ->with('error', 'Could not match an available clinic doctor. Please select one manually below.');
        }

        $check = $this->availabilityService->isSlotAvailable(
            $doctor,
            $parsed['appointment_date'],
            $parsed['appointment_time']
        );

        if (! $check['available']) {
            $alternatives = $this->availabilityService->suggestAlternatives(
                $doctor,
                $parsed['appointment_date'],
                $parsed['appointment_time']
            );

            return redirect()->route('patient.dashboard')
                ->withInput()
                ->with('error', "AI matched {$doctor->display_name}, but that slot is unavailable: {$check['reason']}")
                ->with('ai_parsed_preview', [
                    'doctor_name' => $doctor->display_name,
                    'date' => $parsed['appointment_date'],
                    'time' => $parsed['appointment_time'],
                    'reason' => $parsed['reason_for_visit'],
                    'urgency' => $parsed['urgency'],
                    'source' => $parsed['parser_source'],
                ])
                ->with('slot_alternatives', $alternatives)
                ->with('slot_alternatives_reason', $parsed['reason_for_visit']);
        }

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'doctor_name' => $doctor->display_name,
            'appointment_date' => $parsed['appointment_date'],
            'appointment_time' => $parsed['appointment_time'],
            'reason_for_visit' => $parsed['reason_for_visit'],
            'status' => Appointment::STATUS_PENDING,
            'urgency' => $parsed['urgency'],
            'booked_via' => Appointment::BOOKED_VIA_PATIENT_AI,
            'notes' => "Booked via AI Assistant ({$parsed['parser_source']}).",
            'ai_prompt' => $validated['prompt'],
        ]);

        $urgentFlag = $appointment->isUrgent() ? ' [URGENT priority flagged]' : '';

        return redirect()->route('patient.dashboard')
            ->with(
                'success',
                "AI booked {$appointment->appointment_code} with {$doctor->display_name} on {$appointment->appointment_date->format('M d, Y')} at {$appointment->formatted_time} (Status: Pending).{$urgentFlag}"
            );
    }

    public function cancelAppointment(Request $request, Appointment $appointment): RedirectResponse
    {
        $patient = $this->resolvePatientProfile($request);

        if ((int) $appointment->patient_id !== (int) $patient->id) {
            abort(403, 'You can only cancel your own appointments.');
        }

        if (! in_array($appointment->status, [Appointment::STATUS_PENDING, Appointment::STATUS_APPROVED], true)) {
            return redirect()->route('patient.dashboard')
                ->with('error', "Appointment {$appointment->appointment_code} cannot be cancelled because it is already {$appointment->status}.");
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        return redirect()->route('patient.dashboard')
            ->with('success', "Appointment {$appointment->appointment_code} has been cancelled.");
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $patient = $this->resolvePatientProfile($request);

        $validated = $request->validate([
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'sex' => ['required', Rule::in(Patient::SEX_OPTIONS)],
            'contact_number' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_number' => ['nullable', 'string', 'max:30'],
        ]);

        $patient->update($validated);

        return redirect()->route('patient.dashboard')
            ->with('success', 'Your patient contact details have been updated.');
    }

    private function resolvePatientProfile(Request $request): Patient
    {
        $user = $request->user();

        if ($user->patient) {
            return $user->patient;
        }

        $existing = Patient::whereNull('user_id')
            ->where('email', $user->email)
            ->first();

        if ($existing) {
            $existing->user_id = $user->id;
            $existing->save();

            return $existing;
        }

        $parts = preg_split('/\s+/', trim($user->name), 2);

        return Patient::create([
            'user_id' => $user->id,
            'first_name' => $parts[0] ?? $user->name,
            'last_name' => $parts[1] ?? 'Patient',
            'date_of_birth' => '1995-01-01',
            'sex' => 'Prefer not to say',
            'contact_number' => '09000000000',
            'email' => $user->email,
            'address' => 'Butuan City, Philippines',
        ]);
    }
}
