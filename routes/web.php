<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;

Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [App\Http\Controllers\Auth\PatientRegistrationController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\PatientRegistrationController::class, 'register'])->name('register.post');

    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Role Specific Routes
    Route::middleware(['role:patient'])->group(function () {
        // Routes that REQUIRE profile completion
        Route::middleware(['patient_profile_complete'])->group(function () {
            Route::get('/patient/dashboard', function () {
                return view('patient.dashboard');
            })->name('patient.dashboard');

            // Symptom Checker & Booking
            Route::get('/patient/check-symptoms', [App\Http\Controllers\Patient\PatientBookingController::class, 'index'])->name('patient.symptoms.index');
            Route::post('/patient/check-symptoms/predict', [App\Http\Controllers\Patient\PatientBookingController::class, 'predict'])->name('patient.symptoms.predict');
            Route::get('/patient/book/{doctor}/{branch}', [App\Http\Controllers\Patient\PatientBookingController::class, 'bookForm'])->name('patient.booking.form');
            Route::post('/patient/book', [App\Http\Controllers\Patient\PatientBookingController::class, 'store'])->name('patient.booking.store');
            Route::get('/patient/appointments', [App\Http\Controllers\Patient\PatientBookingController::class, 'history'])->name('patient.appointments.index');
            Route::get('/patient/prescription/download/{appointment}', [App\Http\Controllers\Patient\PrescriptionController::class, 'download'])->name('patient.prescription.download');
        });

        // Routes that DON'T require profile completion (e.g. to finish the profile)
        Route::get('/patient/profile/edit', [App\Http\Controllers\Patient\PatientProfileController::class, 'edit'])->name('patient.profile.edit');
        Route::post('/patient/profile/update', [App\Http\Controllers\Patient\PatientProfileController::class, 'update'])->name('patient.profile.update');
    });

    Route::middleware('role:doctor')->group(function () {
        Route::get('/doctor/dashboard', function () {
            return view('doctor.dashboard');
        })->name('doctor.dashboard');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Doctor Management Routes
        Route::get('/admin/doctors', [App\Http\Controllers\DoctorController::class, 'index'])->name('admin.doctors.index');
        Route::get('/admin/doctors/create', [App\Http\Controllers\DoctorController::class, 'create'])->name('admin.doctors.create');
        Route::post('/admin/doctors', [App\Http\Controllers\DoctorController::class, 'store'])->name('admin.doctors.store');

        // Branch Management Routes
        Route::resource('/admin/branches', App\Http\Controllers\BranchController::class, ['as' => 'admin']);

        // Notification Routes
        Route::get('/notifications/read', function () {
            auth()->user()->unreadNotifications->markAsRead();
            return back();
        })->name('notifications.read');
    });
});
