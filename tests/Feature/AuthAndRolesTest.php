<?php

namespace Tests\Feature;

use App\Models\User;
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
    }

    public function test_public_registration_always_assigns_staff_role_and_prevents_escalation(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Front Desk Staff',
            'email' => 'newstaff@clinic.local',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin', // Malicious escalation attempt must be ignored
        ]);

        $response->assertRedirect('/dashboard');

        $user = User::where('email', 'newstaff@clinic.local')->first();
        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_STAFF, $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_admin_can_access_admin_dashboard_and_staff_cannot(): void
    {
        $admin = User::factory()->admin()->create();
        $staff = User::factory()->staff()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Administrator Dashboard');

        $this->actingAs($staff)
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs($staff)
            ->get('/admin/staff')
            ->assertForbidden();
    }
}
