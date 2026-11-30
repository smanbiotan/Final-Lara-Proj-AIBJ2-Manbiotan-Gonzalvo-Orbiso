<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

/**
 * Authorization policy for Appointment records.
 * Staff and Admin may view, create, and edit; ONLY Admin may delete.
 */
class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->isAdmin();
    }
}
