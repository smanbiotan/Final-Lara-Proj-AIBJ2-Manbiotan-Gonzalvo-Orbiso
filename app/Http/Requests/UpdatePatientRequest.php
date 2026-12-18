<?php

namespace App\Http\Requests;

use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates updating an existing Patient record.
 * Owned by Member 2 — Gerald EJ Gonzalvo.
 */
class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        $patientId = $this->route('patient')?->id;

        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today', 'after:1900-01-01'],
            'sex' => ['required', Rule::in(Patient::SEX_OPTIONS)],
            'contact_number' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-()\s]{7,20}$/'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('patients', 'email')->ignore($patientId)],
            'address' => ['required', 'string', 'max:500'],
            'emergency_contact_name' => ['nullable', 'string', 'max:120'],
            'emergency_contact_number' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-()\s]{7,20}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_of_birth.before_or_equal' => 'Date of birth cannot be in the future.',
            'contact_number.regex' => 'Enter a valid phone number (7 to 20 digits/characters, e.g., 09171234567).',
            'emergency_contact_number.regex' => 'Enter a valid emergency contact phone number.',
        ];
    }
}
