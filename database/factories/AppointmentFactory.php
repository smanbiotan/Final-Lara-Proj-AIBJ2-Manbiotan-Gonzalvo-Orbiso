<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'appointment_date' => fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'appointment_time' => fake()->randomElement(['08:30', '09:00', '10:00', '11:00', '13:30', '14:30', '15:30']),
            'doctor_name' => fake()->randomElement(Appointment::DOCTORS),
            'reason_for_visit' => fake()->randomElement([
                'General Consultation',
                'Blood Pressure Follow-up',
                'Annual Physical Examination',
                'Pediatric Wellness Check',
                'Prenatal Consultation',
                'Laboratory Result Review',
            ]),
            'status' => fake()->randomElement(Appointment::STATUSES),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
