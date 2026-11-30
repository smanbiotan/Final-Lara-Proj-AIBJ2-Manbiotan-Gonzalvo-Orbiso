<x-app-layout>
    <x-slot name="title">Profile Settings</x-slot>
    <x-slot name="header">
        <h1 class="topbar-title">Profile Settings</h1>
    </x-slot>

    <div class="form-stack max-w-form">
        <div class="card card-body">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card card-body">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card card-body">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
