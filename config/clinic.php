<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Local Development Demo Accounts
    |--------------------------------------------------------------------------
    | Used ONLY by Database\Seeders\UserSeeder for local development and
    | classroom demonstrations. Never use default passwords in production.
    */
    'demo_accounts' => [
        'admin' => [
            'name' => 'Three Heads, One Repo (Admin)',
            'email' => env('DEMO_ADMIN_EMAIL', 'admin@clinic.local'),
            'password' => env('DEMO_ADMIN_PASSWORD', 'Admin@12345'),
        ],
        'staff' => [
            'name' => 'Clinic Front Desk Staff',
            'email' => env('DEMO_STAFF_EMAIL', 'staff@clinic.local'),
            'password' => env('DEMO_STAFF_PASSWORD', 'Staff@12345'),
        ],
        'nurse_staff' => [
            'name' => 'Maria Clara Reyes (Staff)',
            'email' => env('DEMO_NURSE_STAFF_EMAIL', 'nurse.staff@clinic.local'),
            'password' => env('DEMO_NURSE_STAFF_PASSWORD', 'Staff@12345'),
        ],
    ],
];
