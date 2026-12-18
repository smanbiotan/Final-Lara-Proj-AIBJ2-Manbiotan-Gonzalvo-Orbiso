<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\DoctorAvailabilityController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientPortalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('patients', PatientController::class)->except(['destroy']);
    Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('patients.destroy');

    Route::resource('appointments', AppointmentController::class)->except(['destroy']);
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('appointments.status');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('appointments.destroy');
});

Route::middleware(['auth', 'role:patient'])
    ->prefix('patient')
    ->name('patient.')
    ->group(function () {
        Route::get('/dashboard', [PatientPortalController::class, 'index'])->name('dashboard');
        Route::get('/slots-preview', [PatientPortalController::class, 'slotsPreview'])->name('slots.preview');
        Route::post('/book-manual', [PatientPortalController::class, 'bookManual'])->name('book.manual');
        Route::post('/book-ai', [PatientPortalController::class, 'bookWithAi'])->name('book.ai');
        Route::patch('/appointments/{appointment}/cancel', [PatientPortalController::class, 'cancelAppointment'])->name('appointments.cancel');
        Route::patch('/profile', [PatientPortalController::class, 'updateProfile'])->name('profile.update');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');

        Route::get('/doctor-availability', [DoctorAvailabilityController::class, 'index'])->name('doctor-availability.index');
        Route::put('/doctor-availability/{doctor}/schedule', [DoctorAvailabilityController::class, 'updateSchedule'])->name('doctor-availability.schedule');
        Route::post('/doctor-availability/{doctor}/unavailability', [DoctorAvailabilityController::class, 'storeUnavailability'])->name('doctor-availability.unavailability.store');
        Route::delete('/doctor-availability/unavailability/{unavailability}', [DoctorAvailabilityController::class, 'destroyUnavailability'])->name('doctor-availability.unavailability.destroy');
    });

require __DIR__ . '/auth.php';
