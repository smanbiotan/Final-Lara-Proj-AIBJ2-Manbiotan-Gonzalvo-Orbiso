<x-guest-layout>
    <h1 class="auth-title">Reset Password</h1>
    <p class="auth-subtitle">Enter your clinic email address to generate a password reset link (logged to storage/logs/laravel.log locally).</p>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="form-stack">
        @csrf

        <div class="form-group">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="auth-row-between">
            <a href="{{ route('login') }}" class="text-small text-muted">Back to login</a>
            <x-primary-button>{{ __('Email Reset Link') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
