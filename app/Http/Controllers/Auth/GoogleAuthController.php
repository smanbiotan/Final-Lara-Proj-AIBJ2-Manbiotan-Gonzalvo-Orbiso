<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Handles "Continue with Google" OAuth 2.0 Sign-In via Laravel Socialite.
 * Security rule: New accounts created via Google ALWAYS receive the 'staff' role, never 'admin'.
 * Existing accounts retain their assigned role (Admin or Staff).
 * Owned by Member 1 — Sherwin Alvin Manbiotan.
 */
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
            $user = new User([
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
            // Explicitly enforce Staff role to prevent privilege escalation
            $user->role = User::ROLE_STAFF;
            $user->email_verified_at = now();
            $user->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $targetRoute = $user->isAdmin() ? 'admin.dashboard' : 'dashboard';

        return redirect()->intended(route($targetRoute, absolute: false))
            ->with('success', "Signed in with Google as {$user->name}.");
    }
}
