<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeds 12 realistic fictional patient records.
 * Owned by Member 2 — Gerald EJ Gonzalvo.
 */
class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            [
                'patient_code' => 'PAT-0001',
                'first_name' => 'Mateo',
                'last_name' => 'Dela Cruz',
                'date_of_birth' => '1988-04-14',
                'sex' => 'Male',
                'contact_number' => '09171234501',
                'email' => 'mateo.delacruz@example.test',
                'address' => 'Purok 3, Brgy. Libertad, Butuan City',
                'emergency_contact_name' => 'Elena Dela Cruz',
                'emergency_contact_number' => '09179876501',
            ],
            [
                'patient_code' => 'PAT-0002',
                'first_name' => 'Camille',
                'last_name' => 'Ramos',
                'date_of_birth' => '1995-09-22',
                'sex' => 'Female',
                'contact_number' => '09181234502',
                'email' => 'camille.ramos@example.test',
                'address' => '142 J.C. Aquino Ave., Brgy. Tandang Sora, Butuan City',
                'emergency_contact_name' => 'Roberto Ramos',
                'emergency_contact_number' => '09189876502',
            ],
            [
                'patient_code' => 'PAT-0003',
                'first_name' => 'Gabriel',
                'last_name' => 'Navarro',
                'date_of_birth' => '1976-11-03',
                'sex' => 'Male',
                'contact_number' => '09191234503',
                'email' => 'gabriel.navarro@example.test',
                'address' => 'Block 4 Lot 9, Villa Kananga, Butuan City',
                'emergency_contact_name' => 'Teresita Navarro',
                'emergency_contact_number' => '09199876503',
            ],
            [
                'patient_code' => 'PAT-0004',
                'first_name' => 'Sofia',
                'last_name' => 'Alvarez',
                'date_of_birth' => '2016-02-19',
                'sex' => 'Female',
                'contact_number' => '09201234504',
                'email' => 'alvarez.family@example.test',
                'address' => 'Purok 6, Brgy. Ampayon, Butuan City',
                'emergency_contact_name' => 'Marites Alvarez',
                'emergency_contact_number' => '09209876504',
            ],
            [
                'patient_code' => 'PAT-0005',
                'first_name' => 'Daniel',
                'last_name' => 'Soriano',
                'date_of_birth' => '1991-07-30',
                'sex' => 'Male',
                'contact_number' => '09211234505',
                'email' => 'daniel.soriano@example.test',
                'address' => '28 Montilla Blvd., Brgy. Diego Silang, Butuan City',
                'emergency_contact_name' => 'Grace Soriano',
                'emergency_contact_number' => '09219876505',
            ],
            [
                'patient_code' => 'PAT-0006',
                'first_name' => 'Isabela',
                'last_name' => 'Castillo',
                'date_of_birth' => '1998-12-08',
                'sex' => 'Female',
                'contact_number' => '09221234506',
                'email' => 'isabela.castillo@example.test',
                'address' => 'Purok 2, Brgy. Doongan, Butuan City',
                'emergency_contact_name' => 'Arturo Castillo',
                'emergency_contact_number' => '09229876506',
            ],
            [
                'patient_code' => 'PAT-0007',
                'first_name' => 'Rafael',
                'last_name' => 'Magsaysay',
                'date_of_birth' => '1964-06-11',
                'sex' => 'Male',
                'contact_number' => '09231234507',
                'email' => 'rafael.magsaysay@example.test',
                'address' => 'Purok 1, Brgy. Bancasi, Butuan City',
                'emergency_contact_name' => 'Lourdes Magsaysay',
                'emergency_contact_number' => '09239876507',
            ],
            [
                'patient_code' => 'PAT-0008',
                'first_name' => 'Patricia',
                'last_name' => 'Lim',
                'date_of_birth' => '2001-03-27',
                'sex' => 'Female',
                'contact_number' => '09241234508',
                'email' => 'patricia.lim@example.test',
                'address' => '77 Ochoa Ave., Brgy. Limaha, Butuan City',
                'emergency_contact_name' => 'Henry Lim',
                'emergency_contact_number' => '09249876508',
            ],
            [
                'patient_code' => 'PAT-0009',
                'first_name' => 'Miguel',
                'last_name' => 'Ocampo',
                'date_of_birth' => '1983-10-05',
                'sex' => 'Male',
                'contact_number' => '09251234509',
                'email' => 'miguel.ocampo@example.test',
                'address' => 'Purok 5, Brgy. San Vicente, Butuan City',
                'emergency_contact_name' => 'Joy Ocampo',
                'emergency_contact_number' => '09259876509',
            ],
            [
                'patient_code' => 'PAT-0010',
                'first_name' => 'Andrea',
                'last_name' => 'Pascual',
                'date_of_birth' => '1993-01-16',
                'sex' => 'Female',
                'contact_number' => '09261234510',
                'email' => 'andrea.pascual@example.test',
                'address' => 'Purok 8, Brgy. Baan Km. 3, Butuan City',
                'emergency_contact_name' => 'Noel Pascual',
                'emergency_contact_number' => '09269876510',
            ],
            [
                'patient_code' => 'PAT-0011',
                'first_name' => 'Christian',
                'last_name' => 'Velasco',
                'date_of_birth' => '2003-08-12',
                'sex' => 'Prefer not to say',
                'contact_number' => '09271234511',
                'email' => 'christian.velasco@example.test',
                'address' => 'Purok 4, Brgy. Ambago, Butuan City',
                'emergency_contact_name' => 'Nora Velasco',
                'emergency_contact_number' => '09279876511',
            ],
            [
                'patient_code' => 'PAT-0012',
                'first_name' => 'Liza',
                'last_name' => 'Fernandez',
                'date_of_birth' => '1979-05-25',
                'sex' => 'Female',
                'contact_number' => '09281234512',
                'email' => null,
                'address' => 'Purok 2, Brgy. Agusan Pequeno, Butuan City',
                'emergency_contact_name' => 'Carlos Fernandez',
                'emergency_contact_number' => '09289876512',
            ],
        ];

        $demoPatientUser = User::where('email', config('clinic.demo_accounts.patient.email'))->first();

        foreach ($patients as $data) {
            $patient = Patient::firstOrNew(['patient_code' => $data['patient_code']]);
            $patient->patient_code = $data['patient_code'];
            $patient->fill(collect($data)->except('patient_code')->all());

            if ($data['patient_code'] === 'PAT-0001' && $demoPatientUser) {
                $patient->user_id = $demoPatientUser->id;
                $patient->email = $demoPatientUser->email;
            }

            $patient->save();
        }
    }
}
