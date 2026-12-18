<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')
                ->with('error', 'Google Sign-In is not configured yet. Check GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in .env.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            try {
                $googleUser = Socialite::driver('google')->stateless()->user();
            } catch (Throwable $inner) {
                return redirect()->route('login')
                    ->with('error', 'Google Sign-In session expired. Please try again or sign in with your email and password.');
            }
        } catch (Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Google Sign-In was cancelled or failed. Please try again or sign in with your email and password.');
        }

        $email = Str::lower((string) $googleUser->getEmail());

        if ($email === '') {
            return redirect()->route('login')
                ->with('error', 'Your Google account did not return an email address.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            $user->google_id = $user->google_id ?: $googleUser->getId();
            if ($googleUser->getAvatar()) {
                $user->avatar = $googleUser->getAvatar();
            }
            if (is_null($user->email_verified_at)) {
                $user->email_verified_at = now();
            }
            $user->save();
        } else {
            $displayName = $googleUser->getName() ?: Str::before($email, '@');
            $user = new User([
                'name' => $displayName,
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
            $user->role = User::ROLE_PATIENT;
            $user->email_verified_at = now();
            $user->save();

            $existingPatient = Patient::whereNull('user_id')->where('email', $email)->first();
            if ($existingPatient) {
                $existingPatient->user_id = $user->id;
                $existingPatient->save();
            } else {
                $parts = preg_split('/\s+/', trim($displayName), 2);
                Patient::create([
                    'user_id' => $user->id,
                    'first_name' => $parts[0] ?? $displayName,
                    'last_name' => $parts[1] ?? 'Patient',
                    'date_of_birth' => '1995-01-01',
                    'sex' => 'Prefer not to say',
                    'contact_number' => '09000000000',
                    'email' => $email,
                    'address' => 'Update your address in Patient Portal',
                ]);
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route($user->dashboardRouteName(), absolute: false))
            ->with('success', "Signed in with Google as {$user->name}.");
    }
}
