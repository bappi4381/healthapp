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

    Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Role Specific Routes
    Route::middleware('role:patient')->group(function () {
        Route::get('/patient/dashboard', function () {
            return view('patient.dashboard');
        })->name('patient.dashboard');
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
    });
});
