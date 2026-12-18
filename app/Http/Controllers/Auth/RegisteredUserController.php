<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $sexOptions = Patient::SEX_OPTIONS;

        return view('auth.register', compact('sexOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $hasSplitName = $request->filled('first_name') || $request->filled('last_name');

        $validated = $request->validate([
            'name' => [$hasSplitName ? 'nullable' : 'required', 'string', 'max:255'],
            'first_name' => [$hasSplitName ? 'required' : 'nullable', 'string', 'max:100'],
            'last_name' => [$hasSplitName ? 'required' : 'nullable', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'sex' => ['nullable', Rule::in(Patient::SEX_OPTIONS)],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($hasSplitName) {
            $firstName = trim((string) $validated['first_name']);
            $lastName = trim((string) $validated['last_name']);
            $fullName = trim("{$firstName} {$lastName}");
        } else {
            $fullName = trim((string) $validated['name']);
            $parts = preg_split('/\s+/', $fullName, 2);
            $firstName = $parts[0] ?? $fullName;
            $lastName = $parts[1] ?? 'Patient';
        }

        $user = DB::transaction(function () use ($validated, $fullName, $firstName, $lastName): User {
            $user = new User([
                'name' => $fullName,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);
            $user->role = User::ROLE_PATIENT;
            $user->save();

            $existingPatient = Patient::whereNull('user_id')
                ->where('email', $validated['email'])
                ->first();

            if ($existingPatient) {
                $existingPatient->user_id = $user->id;
                $existingPatient->save();
            } else {
                Patient::create([
                    'user_id' => $user->id,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'date_of_birth' => $validated['date_of_birth'] ?? '1995-01-01',
                    'sex' => $validated['sex'] ?? 'Prefer not to say',
                    'contact_number' => $validated['contact_number'] ?? '09000000000',
                    'email' => $validated['email'],
                    'address' => $validated['address'] ?? 'Butuan City, Philippines',
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('patient.dashboard')
            ->with('success', 'Welcome! Your Patient account is ready. You can now book appointments manually or with our AI Assistant.');
    }
}
