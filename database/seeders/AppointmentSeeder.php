<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Seeds 16 realistic fictional appointments linked to seeded patients.
 * Owned by Member 3 — Anthony Josh Orbiso.
 */
class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::whereIn('patient_code', [
            'PAT-0001', 'PAT-0002', 'PAT-0003', 'PAT-0004', 'PAT-0005', 'PAT-0006',
            'PAT-0007', 'PAT-0008', 'PAT-0009', 'PAT-0010', 'PAT-0011',
        ])->get()->keyBy('patient_code');

        if ($patients->isEmpty()) {
            return;
        }

        $today = Carbon::today();
        $doctors = Appointment::DOCTORS;

        $appointments = [
            // Historical appointments across previous months for rich Chart.js monthly trend data
            [
                'appointment_code' => 'APT-0001',
                'patient_code' => 'PAT-0001',
                'appointment_date' => $today->copy()->subMonths(4)->startOfMonth()->addDays(6)->toDateString(),
                'appointment_time' => '09:00',
                'doctor_name' => $doctors[0],
                'reason_for_visit' => 'Annual Physical Examination',
                'status' => Appointment::STATUS_COMPLETED,
                'notes' => 'Normal vitals recorded. Cleared for routine annual health certificate.',
            ],
            [
                'appointment_code' => 'APT-0002',
                'patient_code' => 'PAT-0003',
                'appointment_date' => $today->copy()->subMonths(4)->startOfMonth()->addDays(15)->toDateString(),
                'appointment_time' => '10:30',
                'doctor_name' => $doctors[1],
                'reason_for_visit' => 'Hypertension Follow-up',
                'status' => Appointment::STATUS_COMPLETED,
                'notes' => 'Blood pressure stabilized at 125/80 mmHg. Continue maintenance medication.',
            ],
            [
                'appointment_code' => 'APT-0003',
                'patient_code' => 'PAT-0004',
                'appointment_date' => $today->copy()->subMonths(3)->startOfMonth()->addDays(4)->toDateString(),
                'appointment_time' => '08:30',
                'doctor_name' => $doctors[2],
                'reason_for_visit' => 'Pediatric Immunization Check',
                'status' => Appointment::STATUS_COMPLETED,
                'notes' => 'Booster vaccination completed without adverse reaction.',
            ],
            [
                'appointment_code' => 'APT-0004',
                'patient_code' => 'PAT-0002',
                'appointment_date' => $today->copy()->subMonths(3)->startOfMonth()->addDays(18)->toDateString(),
                'appointment_time' => '14:00',
                'doctor_name' => $doctors[4],
                'reason_for_visit' => 'Routine OB-GYN Consultation',
                'status' => Appointment::STATUS_CANCELLED,
                'notes' => 'Patient requested rescheduling due to travel conflict.',
            ],
            [
                'appointment_code' => 'APT-0005',
                'patient_code' => 'PAT-0005',
                'appointment_date' => $today->copy()->subMonths(2)->startOfMonth()->addDays(8)->toDateString(),
                'appointment_time' => '11:00',
                'doctor_name' => $doctors[0],
                'reason_for_visit' => 'Persistent Cough & Fever',
                'status' => Appointment::STATUS_COMPLETED,
                'notes' => 'Prescribed oral antibiotics and advised 3 days rest.',
            ],
            [
                'appointment_code' => 'APT-0006',
                'patient_code' => 'PAT-0007',
                'appointment_date' => $today->copy()->subMonths(2)->startOfMonth()->addDays(14)->toDateString(),
                'appointment_time' => '09:30',
                'doctor_name' => $doctors[1],
                'reason_for_visit' => 'Fasting Blood Sugar Review',
                'status' => Appointment::STATUS_COMPLETED,
                'notes' => 'HbA1c improved compared to previous quarter.',
            ],
            [
                'appointment_code' => 'APT-0007',
                'patient_code' => 'PAT-0008',
                'appointment_date' => $today->copy()->subMonths(2)->startOfMonth()->addDays(21)->toDateString(),
                'appointment_time' => '15:00',
                'doctor_name' => $doctors[3],
                'reason_for_visit' => 'Allergic Rhinitis Consultation',
                'status' => Appointment::STATUS_COMPLETED,
                'notes' => 'Antihistamine therapy provided.',
            ],
            [
                'appointment_code' => 'APT-0008',
                'patient_code' => 'PAT-0006',
                'appointment_date' => $today->copy()->subMonth()->startOfMonth()->addDays(5)->toDateString(),
                'appointment_time' => '10:00',
                'doctor_name' => $doctors[4],
                'reason_for_visit' => 'First Trimester Prenatal Check',
                'status' => Appointment::STATUS_COMPLETED,
                'notes' => 'Prenatal vitamins prescribed. Next follow-up in 4 weeks.',
            ],
            [
                'appointment_code' => 'APT-0009',
                'patient_code' => 'PAT-0009',
                'appointment_date' => $today->copy()->subMonth()->startOfMonth()->addDays(12)->toDateString(),
                'appointment_time' => '13:30',
                'doctor_name' => $doctors[0],
                'reason_for_visit' => 'Lower Back Pain Evaluation',
                'status' => Appointment::STATUS_COMPLETED,
                'notes' => 'Recommended physical therapy stretches and ergonomic support.',
            ],
            [
                'appointment_code' => 'APT-0010',
                'patient_code' => 'PAT-0010',
                'appointment_date' => $today->copy()->subMonth()->startOfMonth()->addDays(19)->toDateString(),
                'appointment_time' => '16:00',
                'doctor_name' => $doctors[3],
                'reason_for_visit' => 'Migraine Management Consultation',
                'status' => Appointment::STATUS_CANCELLED,
                'notes' => 'Cancelled 24 hours prior to visit.',
            ],
            // Current & upcoming appointments
            [
                'appointment_code' => 'APT-0011',
                'patient_code' => 'PAT-0002',
                'appointment_date' => $today->toDateString(),
                'appointment_time' => '09:00',
                'doctor_name' => $doctors[4],
                'reason_for_visit' => 'Rescheduled OB-GYN Wellness Exam',
                'status' => Appointment::STATUS_APPROVED,
                'notes' => 'Confirmed via SMS reminder.',
            ],
            [
                'appointment_code' => 'APT-0012',
                'patient_code' => 'PAT-0001',
                'appointment_date' => $today->toDateString(),
                'appointment_time' => '10:30',
                'doctor_name' => $doctors[0],
                'reason_for_visit' => 'Laboratory Result Review',
                'status' => Appointment::STATUS_PENDING,
                'notes' => 'Bring printed CBC and lipid profile results.',
            ],
            [
                'appointment_code' => 'APT-0013',
                'patient_code' => 'PAT-0006',
                'appointment_date' => $today->copy()->addDays(1)->toDateString(),
                'appointment_time' => '14:00',
                'doctor_name' => $doctors[4],
                'reason_for_visit' => 'Monthly Prenatal Follow-up',
                'status' => Appointment::STATUS_APPROVED,
                'notes' => 'Ultrasound review scheduled.',
            ],
            [
                'appointment_code' => 'APT-0014',
                'patient_code' => 'PAT-0003',
                'appointment_date' => $today->copy()->addDays(2)->toDateString(),
                'appointment_time' => '09:30',
                'doctor_name' => $doctors[1],
                'reason_for_visit' => 'Quarterly Cardiology & BP Check',
                'status' => Appointment::STATUS_PENDING,
                'notes' => 'Patient advised to bring home blood pressure log.',
            ],
            [
                'appointment_code' => 'APT-0015',
                'patient_code' => 'PAT-0011',
                'appointment_date' => $today->copy()->addDays(3)->toDateString(),
                'appointment_time' => '11:00',
                'doctor_name' => $doctors[3],
                'reason_for_visit' => 'Pre-Enrollment Medical Clearance',
                'status' => Appointment::STATUS_PENDING,
                'notes' => 'Requires school medical form signing.',
            ],
            [
                'appointment_code' => 'APT-0016',
                'patient_code' => 'PAT-0007',
                'appointment_date' => $today->copy()->addDays(5)->toDateString(),
                'appointment_time' => '08:30',
                'doctor_name' => $doctors[1],
                'reason_for_visit' => 'Diabetes Medication Refill & Check',
                'status' => Appointment::STATUS_APPROVED,
                'notes' => 'Fasting required 8 hours prior to visit.',
            ],
        ];
        // Note: PAT-0012 (Liza Fernandez) is intentionally left with 0 appointments
        // so Admin safe-deletion testing can demonstrate deleting a patient with no appointments
        // vs. blocking deletion of a patient who has linked appointments!

        foreach ($appointments as $item) {
            $patient = $patients->get($item['patient_code']);
            if (! $patient) {
                continue;
            }

            $appointment = Appointment::firstOrNew(['appointment_code' => $item['appointment_code']]);
            $appointment->appointment_code = $item['appointment_code'];
            $appointment->patient_id = $patient->id;
            $appointment->appointment_date = $item['appointment_date'];
            $appointment->appointment_time = $item['appointment_time'];
            $appointment->doctor_name = $item['doctor_name'];
            $appointment->reason_for_visit = $item['reason_for_visit'];
            $appointment->status = $item['status'];
            $appointment->notes = $item['notes'];
            $appointment->save();
        }
    }
}
