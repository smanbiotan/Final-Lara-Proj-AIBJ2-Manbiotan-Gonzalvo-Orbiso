<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\DoctorAvailabilitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_protected_modules(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/patients')->assertRedirect('/login');
        $this->get('/appointments')->assertRedirect('/login');
        $this->get('/patient/dashboard')->assertRedirect('/login');
    }

    public function test_public_registration_always_assigns_patient_role_and_prevents_escalation(): void
    {
        $response = $this->post('/register', [
            'first_name' => 'Elena',
            'last_name' => 'Villanueva',
            'date_of_birth' => '1997-05-12',
            'sex' => 'Female',
            'contact_number' => '09171234999',
            'address' => 'Brgy. Libertad, Butuan City',
            'email' => 'newpatient@clinic.local',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/patient/dashboard');

        $user = User::where('email', 'newpatient@clinic.local')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_PATIENT, $user->role);
        $this->assertNotNull($user->patient);
        $this->assertSame('Elena Villanueva', $user->patient->full_name);
    }

    public function test_role_based_access_control_enforces_three_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();
        $patient = User::factory()->patient()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/doctor-availability')->assertOk();

        $this->actingAs($staff)->get('/dashboard')->assertOk();
        $this->actingAs($staff)->get('/patients')->assertOk();
        $this->actingAs($staff)->get('/admin')->assertForbidden();
        $this->actingAs($staff)->get('/patient/dashboard')->assertForbidden();

        $this->actingAs($patient)->get('/patient/dashboard')->assertOk();
        $this->actingAs($patient)->get('/dashboard')->assertForbidden();
        $this->actingAs($patient)->get('/patients')->assertForbidden();
        $this->actingAs($patient)->get('/appointments')->assertForbidden();
        $this->actingAs($patient)->get('/admin')->assertForbidden();
    }

    public function test_patient_can_book_via_ai_fallback_and_create_pending_appointment(): void
    {
        $this->seed(DoctorAvailabilitySeeder::class);

        $user = User::factory()->patient()->create(['name' => 'Test Patient', 'email' => 'tp@clinic.local']);
        Patient::create([
            'user_id' => $user->id,
            'first_name' => 'Test',
            'last_name' => 'Patient',
            'date_of_birth' => '1994-03-10',
            'sex' => 'Male',
            'contact_number' => '09171112222',
            'email' => 'tp@clinic.local',
            'address' => 'Butuan City',
        ]);

        $response = $this->actingAs($user)->post('/patient/book-ai', [
            'prompt' => 'Please book me with Dr. Mendoza next Monday at 10:00 AM for my child high fever',
        ]);

        $response->assertRedirect('/patient/dashboard');
        $this->assertDatabaseHas('appointments', [
            'status' => 'Pending',
            'urgency' => 'high',
            'booked_via' => 'patient_ai',
            'doctor_name' => 'Dr. Rafael Jose Mendoza (Internal Medicine)',
        ]);
    }
}
