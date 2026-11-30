<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds development Admin and Staff accounts using values configured in .env / config/clinic.php.
 * Owned by Member 1 — Sherwin Alvin Manbiotan.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $demo = config('clinic.demo_accounts');

        $accounts = [
            [
                'email' => $demo['admin']['email'],
                'name' => $demo['admin']['name'],
                'password' => $demo['admin']['password'],
                'role' => User::ROLE_ADMIN,
            ],
            [
                'email' => $demo['staff']['email'],
                'name' => $demo['staff']['name'],
                'password' => $demo['staff']['password'],
                'role' => User::ROLE_STAFF,
            ],
            [
                'email' => $demo['nurse_staff']['email'],
                'name' => $demo['nurse_staff']['name'],
                'password' => $demo['nurse_staff']['password'],
                'role' => User::ROLE_STAFF,
            ],
        ];

        foreach ($accounts as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);
            $user->name = $data['name'];
            $user->password = Hash::make($data['password']);
            $user->email_verified_at = now();
            // Explicitly assign role outside mass assignment
            $user->role = $data['role'];
            $user->save();
        }
    }
}
