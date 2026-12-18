<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

/**
 * Authorization policy for Patient records.
 * Staff and Admin may view, create, and edit; ONLY Admin may delete.
 */
class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function view(User $user, Patient $patient): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function update(User $user, Patient $patient): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $user->isAdmin();
    }
}
