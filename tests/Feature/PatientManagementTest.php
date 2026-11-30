<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_create_view_and_edit_patients_but_cannot_delete(): void
    {
        $staff = User::factory()->staff()->create();

        $createResponse = $this->actingAs($staff)->post('/patients', [
            'first_name' => 'Juan',
            'last_name' => 'Luna',
            'date_of_birth' => '1992-05-10',
            'sex' => 'Male',
            'contact_number' => '09171234567',
            'email' => 'juan.luna@example.test',
            'address' => 'Brgy. Libertad, Butuan City',
            'emergency_contact_name' => 'Antonio Luna',
            'emergency_contact_number' => '09179876543',
        ]);

        $patient = Patient::first();
        $this->assertNotNull($patient);
        $this->assertStringStartsWith('PAT-', $patient->patient_code);
        $createResponse->assertRedirect(route('patients.show', $patient));

        $this->actingAs($staff)
            ->get(route('patients.index', ['search' => 'Luna']))
            ->assertOk()
            ->assertSee('Juan Luna');

        $this->actingAs($staff)
            ->put(route('patients.update', $patient), [
                'first_name' => 'Juanito',
                'last_name' => 'Luna',
                'date_of_birth' => '1992-05-10',
                'sex' => 'Male',
                'contact_number' => '09171234567',
                'email' => 'juan.luna@example.test',
                'address' => 'Brgy. Libertad, Butuan City',
            ])
            ->assertRedirect(route('patients.show', $patient));

        $this->assertDatabaseHas('patients', ['id' => $patient->id, 'first_name' => 'Juanito']);

        // Staff direct DELETE request must return 403 Forbidden
        $this->actingAs($staff)
            ->delete(route('patients.destroy', $patient))
            ->assertForbidden();

        $this->assertDatabaseHas('patients', ['id' => $patient->id]);
    }

    public function test_admin_deletion_blocks_patients_with_appointments_and_deletes_unlinked_patients(): void
    {
        $admin = User::factory()->admin()->create();
        $patientWithAppt = Patient::factory()->create();
        Appointment::factory()->create(['patient_id' => $patientWithAppt->id]);

        $this->actingAs($admin)
            ->delete(route('patients.destroy', $patientWithAppt))
            ->assertRedirect(route('patients.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('patients', ['id' => $patientWithAppt->id]);

        $unlinkedPatient = Patient::factory()->create();
        $this->actingAs($admin)
            ->delete(route('patients.destroy', $unlinkedPatient))
            ->assertRedirect(route('patients.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('patients', ['id' => $unlinkedPatient->id]);
    }
}
