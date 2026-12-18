<section>
    <header class="mb-4">
        <h2 class="card-title">Delete Account</h2>
        <p class="card-subtitle">Once your account is deleted, you will lose access to the system immediately.</p>
    </header>

    <button type="button" class="btn btn-danger" data-modal-open="modal-confirm-user-deletion">
        {{ __('Delete My Account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()">
        <form method="post" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <h2 class="modal-title">Confirm Account Deletion</h2>
            <p class="modal-text">Enter your current password to confirm you want to permanently delete your account.</p>

            <div class="form-group mt-4">
                <x-input-label for="delete_account_password" value="{{ __('Password') }}" class="sr-only" />
                <div class="password-input-wrap">
                    <x-text-input id="delete_account_password" name="password" type="password" placeholder="{{ __('Current password') }}" />
                    <button type="button" class="password-toggle-btn" data-toggle-password="delete_account_password" aria-label="Show password" title="Show password">
                        <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg class="icon-eye-off hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-secondary" data-modal-close>{{ __('Cancel') }}</button>
                <x-danger-button>{{ __('Delete Account') }}</x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
