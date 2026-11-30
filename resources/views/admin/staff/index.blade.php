<x-app-layout>
    <x-slot name="title">Staff Account Management</x-slot>
    <x-slot name="header">
        <h1 class="topbar-title">Staff Account Management</h1>
    </x-slot>

    <div class="grid-sidebar-left">
        <div class="card card-body">
            <h2 class="card-title">Add Clinic Staff Account</h2>
            <p class="card-subtitle mb-4">Accounts created here are assigned the <strong>Clinic Staff</strong> role (cannot delete records or open Admin pages).</p>

            <form method="POST" action="{{ route('admin.staff.store') }}" class="form-stack">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Full Name <span class="required-mark">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-control" placeholder="e.g. Juan Dela Cruz">
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address <span class="required-mark">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="staff.name@clinic.local">
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Temporary Password <span class="required-mark">*</span></label>
                    <div class="password-input-wrap">
                        <input type="password" id="password" name="password" required class="form-control">
                        <button type="button" class="password-toggle-btn" data-toggle-password="password" aria-label="Show password" title="Show password">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="icon-eye-off hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password <span class="required-mark">*</span></label>
                    <div class="password-input-wrap">
                        <input type="password" id="password_confirmation" name="password_confirmation" required class="form-control">
                        <button type="button" class="password-toggle-btn" data-toggle-password="password_confirmation" aria-label="Show password" title="Show password">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="icon-eye-off hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Create Staff Account</button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Registered System Accounts</h2>
                    <p class="card-subtitle">Administrators and Clinic Staff with portal access</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name &amp; Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $account)
                            <tr>
                                <td>
                                    <p class="text-bold">{{ $account->name }}</p>
                                    <p class="text-small text-muted">{{ $account->email }}</p>
                                </td>
                                <td class="whitespace-nowrap">
                                    <span class="badge {{ $account->isAdmin() ? 'badge-admin' : 'badge-staff' }}">
                                        {{ $account->roleLabel() }}
                                    </span>
                                </td>
                                <td class="text-small text-muted whitespace-nowrap">
                                    {{ $account->created_at?->format('M d, Y') }}
                                </td>
                                <td class="text-right whitespace-nowrap">
                                    @if ($account->isStaff() && $account->id !== Auth::id())
                                        <button
                                            type="button"
                                            data-delete-trigger
                                            data-delete-url="{{ route('admin.staff.destroy', $account) }}"
                                            data-delete-name="{{ $account->name }} ({{ $account->email }})"
                                            data-delete-type="Staff Account"
                                            class="action-link action-delete"
                                        >
                                            Delete
                                        </button>
                                    @else
                                        <span class="text-small text-muted">Protected</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="pagination-wrapper">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
