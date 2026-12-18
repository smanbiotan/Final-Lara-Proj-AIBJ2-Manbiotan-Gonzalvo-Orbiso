<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
            [
                'email' => $demo['patient']['email'],
                'name' => $demo['patient']['name'],
                'password' => $demo['patient']['password'],
                'role' => User::ROLE_PATIENT,
            ],
        ];

        foreach ($accounts as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);
            $user->name = $data['name'];
            $user->password = Hash::make($data['password']);
            $user->email_verified_at = now();
            $user->role = $data['role'];
            $user->save();
        }
    }
}
