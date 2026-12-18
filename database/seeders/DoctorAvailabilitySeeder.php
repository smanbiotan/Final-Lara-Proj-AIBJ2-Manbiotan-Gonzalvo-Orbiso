<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\DoctorUnavailability;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DoctorAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            [
                'name' => 'Dr. Miguel Antonio Santos',
                'specialty' => 'General Medicine',
                'display_name' => 'Dr. Miguel Antonio Santos (General Medicine)',
                'slot_duration_minutes' => 30,
                'bio' => 'Outpatient primary care, annual physical exams, general checkups, and routine lab reviews.',
                'days' => [
                    1 => ['09:00', '17:00'],
                    2 => ['09:00', '17:00'],
                    3 => ['09:00', '17:00'],
                    4 => ['09:00', '17:00'],
                    5 => ['09:00', '17:00'],
                    6 => ['09:00', '13:00'],
                ],
            ],
            [
                'name' => 'Dr. Camille Rose Reyes',
                'specialty' => 'General Medicine',
                'display_name' => 'Dr. Camille Rose Reyes (General Medicine)',
                'slot_duration_minutes' => 30,
                'bio' => 'General outpatient consultations, preventive screenings, and acute illness care.',
                'days' => [
                    1 => ['09:00', '17:00'],
                    2 => ['09:00', '17:00'],
                    3 => ['09:00', '17:00'],
                    4 => ['09:00', '17:00'],
                    5 => ['09:00', '17:00'],
                    6 => ['09:00', '14:00'],
                ],
            ],
            [
                'name' => 'Dr. Rafael Jose Mendoza',
                'specialty' => 'Internal Medicine',
                'display_name' => 'Dr. Rafael Jose Mendoza (Internal Medicine)',
                'slot_duration_minutes' => 30,
                'bio' => 'Adult internal medicine, hypertension and blood pressure management, and metabolic care.',
                'days' => [
                    1 => ['09:00', '17:00'],
                    2 => ['09:00', '17:00'],
                    3 => ['09:00', '17:00'],
                    4 => ['09:00', '17:00'],
                    5 => ['09:00', '17:00'],
                    6 => ['09:00', '13:00'],
                ],
            ],
            [
                'name' => 'Dr. Patricia Mae Lim',
                'specialty' => 'Internal Medicine',
                'display_name' => 'Dr. Patricia Mae Lim (Internal Medicine)',
                'slot_duration_minutes' => 30,
                'bio' => 'Chronic adult disease management, diabetes and lipid follow-ups, and diagnostic reviews.',
                'days' => [
                    1 => ['09:00', '17:00'],
                    2 => ['09:00', '17:00'],
                    3 => ['09:00', '17:00'],
                    4 => ['09:00', '17:00'],
                    5 => ['09:00', '17:00'],
                    6 => ['09:00', '12:00'],
                ],
            ],
            [
                'name' => 'Dr. Angela Mae Bautista',
                'specialty' => 'OB-GYN',
                'display_name' => 'Dr. Angela Mae Bautista (OB-GYN)',
                'slot_duration_minutes' => 30,
                'bio' => 'Prenatal care, women’s health consultations, and ultrasound follow-ups.',
                'days' => [
                    2 => ['09:00', '17:00'],
                    3 => ['09:00', '17:00'],
                    4 => ['09:00', '17:00'],
                    5 => ['09:00', '17:00'],
                    6 => ['09:00', '15:00'],
                ],
            ],
        ];

        $activeDisplayNames = array_column($definitions, 'display_name');

        // Deactivate legacy seeded doctors if seeding over an existing database
        Doctor::whereNotIn('display_name', $activeDisplayNames)->update(['is_active' => false]);

        $seededDoctors = [];

        foreach ($definitions as $def) {
            $doctor = Doctor::updateOrCreate(
                ['display_name' => $def['display_name']],
                [
                    'name' => $def['name'],
                    'specialty' => $def['specialty'],
                    'slot_duration_minutes' => $def['slot_duration_minutes'],
                    'is_active' => true,
                    'bio' => $def['bio'],
                ]
            );

            $seededDoctors[$def['name']] = $doctor;

            foreach (array_keys(Doctor::DAYS_OF_WEEK) as $dayNum) {
                $isAvailable = array_key_exists($dayNum, $def['days']);
                $start = $isAvailable ? $def['days'][$dayNum][0] . ':00' : '09:00:00';
                $end = $isAvailable ? $def['days'][$dayNum][1] . ':00' : '17:00:00';

                DoctorSchedule::updateOrCreate(
                    ['doctor_id' => $doctor->id, 'day_of_week' => $dayNum],
                    [
                        'start_time' => $start,
                        'end_time' => $end,
                        'is_available' => $isAvailable,
                    ]
                );
            }
        }

        if (isset($seededDoctors['Dr. Camille Rose Reyes'])) {
            DoctorUnavailability::firstOrCreate(
                [
                    'doctor_id' => $seededDoctors['Dr. Camille Rose Reyes']->id,
                    'unavailable_date' => Carbon::today()->addDays(4)->toDateString(),
                    'start_time' => '09:00:00',
                    'end_time' => '12:00:00',
                ],
                ['reason' => 'Morning Hospital Rounds']
            );
        }

        if (isset($seededDoctors['Dr. Patricia Mae Lim'])) {
            DoctorUnavailability::firstOrCreate(
                [
                    'doctor_id' => $seededDoctors['Dr. Patricia Mae Lim']->id,
                    'unavailable_date' => Carbon::today()->addDays(6)->toDateString(),
                    'start_time' => null,
                    'end_time' => null,
                ],
                ['reason' => 'Regional Medical Conference']
            );
        }
    }
}
