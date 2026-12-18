<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Seeds realistic fictional appointments linked to seeded patients and doctors.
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
        $tomorrow = $today->copy()->addDay()->toDateString();
        $doctors = Appointment::DOCTORS;
        // $doctors[0] = Dr. Miguel Antonio Santos (General Medicine)
        // $doctors[1] = Dr. Camille Rose Reyes (General Medicine)
        // $doctors[2] = Dr. Rafael Jose Mendoza (Internal Medicine)
        // $doctors[3] = Dr. Patricia Mae Lim (Internal Medicine)
        // $doctors[4] = Dr. Angela Mae Bautista (OB-GYN)

        $appointments = [
            // Historical appointments across previous months for Chart.js monthly trend data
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
                'appointment_time' => '09:30',
                'doctor_name' => $doctors[2],
                'reason_for_visit' => 'Family Immunization Check',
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
                'doctor_name' => $doctors[2],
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
                'appointment_date' => $tomorrow,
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
                'reason_for_visit' => 'Quarterly Blood Pressure Check',
                'status' => Appointment::STATUS_PENDING,
                'notes' => 'Patient advised to bring home blood pressure log.',
            ],
            [
                'appointment_code' => 'APT-0015',
                'patient_code' => 'PAT-0011',
                'appointment_date' => $today->copy()->addDays(3)->toDateString(),
                'appointment_time' => '11:00',
                'doctor_name' => $doctors[2],
                'reason_for_visit' => 'Pre-Enrollment Medical Clearance',
                'status' => Appointment::STATUS_PENDING,
                'notes' => 'Requires school medical form signing.',
            ],
            [
                'appointment_code' => 'APT-0016',
                'patient_code' => 'PAT-0007',
                'appointment_date' => $today->copy()->addDays(5)->toDateString(),
                'appointment_time' => '09:30',
                'doctor_name' => $doctors[3],
                'reason_for_visit' => 'Family Wellness & Medication Check',
                'status' => Appointment::STATUS_APPROVED,
                'notes' => 'Routine follow-up consultation.',
            ],
        ];

        // Distinct per-doctor booked slots for tomorrow (Thu, Dec 10, 2026)
        // so switching doctors dynamically updates open/booked 30-min slots (9:00 AM - 4:30 PM)
        $tomorrowSeedRows = [
            // Dr. Miguel Antonio Santos (General Medicine): 09:00, 11:00, 14:30 booked (09:30 OPEN)
            ['APT-0017', 'PAT-0001', '09:00', $doctors[0], 'General Checkup & Vitals Screening', Appointment::STATUS_APPROVED],
            ['APT-0018', 'PAT-0005', '11:00', $doctors[0], 'Routine Laboratory Result Review', Appointment::STATUS_PENDING],
            ['APT-0019', 'PAT-0009', '14:30', $doctors[0], 'General Medicine Consultation', Appointment::STATUS_APPROVED],

            // Dr. Camille Rose Reyes (General Medicine): 09:30, 10:30, 13:30, 15:30 booked
            ['APT-0020', 'PAT-0003', '09:30', $doctors[1], 'Hypertension Follow-up Check', Appointment::STATUS_APPROVED],
            ['APT-0021', 'PAT-0007', '10:30', $doctors[1], 'Annual Preventive Screening', Appointment::STATUS_APPROVED],
            ['APT-0022', 'PAT-0008', '13:30', $doctors[1], 'General Fatigue Evaluation', Appointment::STATUS_PENDING],
            ['APT-0023', 'PAT-0010', '15:30', $doctors[1], 'Cholesterol Panel Review', Appointment::STATUS_APPROVED],

            // Dr. Rafael Jose Mendoza (Internal Medicine): 09:00, 10:00, 13:00, 15:00 booked
            ['APT-0024', 'PAT-0004', '09:00', $doctors[2], 'Family Wellness & Immunization Check', Appointment::STATUS_APPROVED],
            ['APT-0025', 'PAT-0011', '10:00', $doctors[2], 'School Medical Clearance', Appointment::STATUS_PENDING],
            ['APT-0026', 'PAT-0002', '13:00', $doctors[2], 'Family Doctor Consultation', Appointment::STATUS_APPROVED],
            ['APT-0027', 'PAT-0005', '15:00', $doctors[2], 'Seasonal Flu Vaccination', Appointment::STATUS_APPROVED],

            // Dr. Patricia Mae Lim (Internal Medicine): 10:30, 11:30, 14:00, 16:00 booked
            ['APT-0028', 'PAT-0008', '10:30', $doctors[3], 'Allergic Rhinitis Follow-up', Appointment::STATUS_APPROVED],
            ['APT-0029', 'PAT-0010', '11:30', $doctors[3], 'Migraine Care Plan Review', Appointment::STATUS_PENDING],
            ['APT-0030', 'PAT-0001', '14:00', $doctors[3], 'Family Preventive Care Checkup', Appointment::STATUS_APPROVED],
            ['APT-0031', 'PAT-0009', '16:00', $doctors[3], 'Back Pain & Posture Consultation', Appointment::STATUS_APPROVED],

            // Dr. Angela Mae Bautista (OB-GYN): 10:00, 14:00 (APT-0013), 15:30 booked
            ['APT-0032', 'PAT-0002', '10:00', $doctors[4], 'OB-GYN Ultrasound Consultation', Appointment::STATUS_APPROVED],
            ['APT-0033', 'PAT-0006', '15:30', $doctors[4], 'Women’s Health Annual Screening', Appointment::STATUS_PENDING],
        ];

        foreach ($tomorrowSeedRows as [$code, $patCode, $time, $docDisplay, $reason, $status]) {
            $appointments[] = [
                'appointment_code' => $code,
                'patient_code' => $patCode,
                'appointment_date' => $tomorrow,
                'appointment_time' => $time,
                'doctor_name' => $docDisplay,
                'reason_for_visit' => $reason,
                'status' => $status,
                'notes' => 'Scheduled consultation slot for ' . $docDisplay . '.',
            ];
        }

        // Note: PAT-0012 (Liza Fernandez) is intentionally left with 0 appointments
        // so Admin safe-deletion testing can demonstrate deleting a patient with no appointments
        // vs. blocking deletion of a patient who has linked appointments!

        $doctorsByDisplay = Doctor::all()->keyBy('display_name');

        foreach ($appointments as $item) {
            $patient = $patients->get($item['patient_code']);
            if (! $patient) {
                continue;
            }

            $matchedDoctor = $doctorsByDisplay->get($item['doctor_name']);

            $appointment = Appointment::firstOrNew(['appointment_code' => $item['appointment_code']]);
            $appointment->appointment_code = $item['appointment_code'];
            $appointment->patient_id = $patient->id;
            $appointment->doctor_id = $matchedDoctor?->id;
            $appointment->appointment_date = $item['appointment_date'];
            $appointment->appointment_time = $item['appointment_time'];
            $appointment->doctor_name = $item['doctor_name'];
            $appointment->reason_for_visit = $item['reason_for_visit'];
            $appointment->status = $item['status'];
            $appointment->urgency = $item['appointment_code'] === 'APT-0014'
                ? Appointment::URGENCY_HIGH
                : Appointment::URGENCY_NORMAL;
            $appointment->booked_via = $item['appointment_code'] === 'APT-0012'
                ? Appointment::BOOKED_VIA_PATIENT_AI
                : Appointment::BOOKED_VIA_STAFF;
            $appointment->notes = $item['notes'];
            $appointment->save();
        }
    }
}
