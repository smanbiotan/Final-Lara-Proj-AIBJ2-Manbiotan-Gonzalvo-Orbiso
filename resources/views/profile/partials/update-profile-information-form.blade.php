<section>
    <header class="mb-4">
        <h2 class="card-title">Profile Information</h2>
        <p class="card-subtitle">Update your account's display name and email address.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="form-stack">
        @csrf
        @method('patch')

        <div class="form-group">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="form-group">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="form-group">
            <x-input-label :value="__('Assigned Role')" />
            <div>
                <span class="badge {{ $user->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
                    {{ $user->roleLabel() }} (managed by system administrator)
                </span>
            </div>
        </div>

        <div>
            <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
        </div>
    </form>
</section>
