<x-guest-layout>
    <h1 class="auth-title">Verify Email</h1>
    <p class="auth-subtitle">Please verify your email address by clicking the link we emailed to you.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            <div>A new verification link has been sent to your email address.</div>
        </div>
    @endif

    <div class="auth-row-between mt-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>{{ __('Resend Verification Email') }}</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary">{{ __('Log Out') }}</button>
        </form>
    </div>
</x-guest-layout>
