<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validates creating a new Appointment record.
 * Owned by Member 3 — Anthony Josh Orbiso.
 */
class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('appointment_time')) {
            $this->merge([
                'appointment_time' => substr(trim((string) $this->input('appointment_time')), 0, 5),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'date_format:H:i'],
            'doctor_name' => ['required', 'string', 'max:150'],
            'reason_for_visit' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(Appointment::STATUSES)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Please select an existing patient for this appointment.',
            'patient_id.exists' => 'The selected patient record does not exist.',
            'appointment_date.after_or_equal' => 'New appointments cannot be scheduled in the past.',
            'appointment_time.date_format' => 'Please enter a valid appointment time (HH:MM).',
        ];
    }

    /**
     * Prevent double-booking the same provider at the exact same date & time
     * unless the existing appointment is Cancelled.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if ($this->input('status') === Appointment::STATUS_CANCELLED) {
                return;
            }

            $normalizedTime = $this->input('appointment_time') . ':00';

            $conflictExists = Appointment::where('doctor_name', $this->input('doctor_name'))
                ->whereDate('appointment_date', $this->input('appointment_date'))
                ->where('appointment_time', $normalizedTime)
                ->where('status', '!=', Appointment::STATUS_CANCELLED)
                ->exists();

            if ($conflictExists) {
                $validator->errors()->add(
                    'appointment_time',
                    'This provider already has an active appointment at the selected date and time. Please choose another slot.'
                );
            }
        });
    }
}
