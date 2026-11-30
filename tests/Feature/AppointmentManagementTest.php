<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_schedule_update_and_prevent_double_booking_but_cannot_delete(): void
    {
        $staff = User::factory()->staff()->create();
        $patient = Patient::factory()->create();
        $date = Carbon::tomorrow()->toDateString();
        $doctor = Appointment::DOCTORS[0];

        $response = $this->actingAs($staff)->post('/appointments', [
            'patient_id' => $patient->id,
            'appointment_date' => $date,
            'appointment_time' => '10:00',
            'doctor_name' => $doctor,
            'reason_for_visit' => 'General Checkup',
            'status' => Appointment::STATUS_PENDING,
            'notes' => 'First visit',
        ]);

        $appointment = Appointment::first();
        $this->assertNotNull($appointment);
        $this->assertStringStartsWith('APT-', $appointment->appointment_code);
        $response->assertRedirect(route('appointments.show', $appointment));

        // Double booking same doctor, date, and time must fail validation
        $this->actingAs($staff)->post('/appointments', [
            'patient_id' => $patient->id,
            'appointment_date' => $date,
            'appointment_time' => '10:00',
            'doctor_name' => $doctor,
            'reason_for_visit' => 'Duplicate Slot Test',
            'status' => Appointment::STATUS_PENDING,
        ])->assertSessionHasErrors('appointment_time');

        // Quick status update
        $this->actingAs($staff)
            ->patch(route('appointments.status', $appointment), ['status' => Appointment::STATUS_APPROVED])
            ->assertSessionHas('success');
        $this->assertSame(Appointment::STATUS_APPROVED, $appointment->fresh()->status);

        // Staff direct DELETE request must be forbidden
        $this->actingAs($staff)
            ->delete(route('appointments.destroy', $appointment))
            ->assertForbidden();
    }

    public function test_admin_can_delete_appointment(): void
    {
        $admin = User::factory()->admin()->create();
        $appointment = Appointment::factory()->create();

        $this->actingAs($admin)
            ->delete(route('appointments.destroy', $appointment))
            ->assertRedirect(route('appointments.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
    }
}
