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
            Route::get('/patient/appointments/center', [App\Http\Controllers\Patient\PatientBookingController::class, 'center'])->name('patient.appointments.center');
            Route::get('/patient/check-symptoms', [App\Http\Controllers\Patient\PatientBookingController::class, 'index'])->name('patient.symptoms.index');
            Route::post('/patient/check-symptoms/predict', [App\Http\Controllers\Patient\PatientBookingController::class, 'predict'])->name('patient.symptoms.predict');
            
            // Direct Booking Routes
            Route::get('/patient/direct-booking', [App\Http\Controllers\Patient\PatientBookingController::class, 'directIndex'])->name('patient.booking.direct.index');
            Route::get('/patient/direct-booking/doctors', [App\Http\Controllers\Patient\PatientBookingController::class, 'selectDoctor'])->name('patient.booking.direct.doctors');
            
            Route::get('/patient/book/{doctor}/{branch}', [App\Http\Controllers\Patient\PatientBookingController::class, 'bookForm'])->name('patient.booking.form');
            Route::post('/patient/book', [App\Http\Controllers\Patient\PatientBookingController::class, 'store'])->name('patient.booking.store');
            Route::get('/patient/appointments', [App\Http\Controllers\Patient\PatientBookingController::class, 'history'])->name('patient.appointments.index');
            Route::get('/patient/appointments/{appointment}', [App\Http\Controllers\Patient\PatientBookingController::class, 'show'])->name('patient.appointments.show');

            // Advanced Scheduling (Reschedule/Cancel)
            Route::get('/patient/appointments/{appointment}/reschedule', [App\Http\Controllers\Patient\PatientBookingController::class, 'reschedule'])->name('patient.appointments.reschedule');
            Route::post('/patient/appointments/{appointment}/reschedule', [App\Http\Controllers\Patient\PatientBookingController::class, 'storeReschedule'])->name('patient.appointments.reschedule.store');
            Route::post('/patient/appointments/{appointment}/cancel', [App\Http\Controllers\Patient\PatientBookingController::class, 'cancel'])->name('patient.appointments.cancel');
            Route::get('/patient/prescription/download/{appointment}', [App\Http\Controllers\Patient\PrescriptionController::class, 'download'])->name('patient.prescription.download');
            
            // Slots API
            Route::get('/api/slots', [App\Http\Controllers\Patient\PatientBookingController::class, 'getAvailableSlots'])->name('api.slots');
        });

        // Routes that DON'T require profile completion (e.g. to finish the profile)
        Route::get('/patient/profile/edit', [App\Http\Controllers\Patient\PatientProfileController::class, 'edit'])->name('patient.profile.edit');
        Route::post('/patient/profile/update', [App\Http\Controllers\Patient\PatientProfileController::class, 'update'])->name('patient.profile.update');
    });

    Route::middleware('role:doctor')->group(function () {
        Route::get('/doctor/dashboard', function () {
            return view('doctor.dashboard');
        })->name('doctor.dashboard');

        // Appointment Management
        Route::get('/doctor/appointments', [App\Http\Controllers\Doctor\DoctorAppointmentController::class, 'index'])->name('doctor.appointments.index');
        Route::get('/doctor/appointments/{appointment}', [App\Http\Controllers\Doctor\DoctorAppointmentController::class, 'show'])->name('doctor.appointments.show');
        Route::patch('/doctor/appointments/{appointment}/status', [App\Http\Controllers\Doctor\DoctorAppointmentController::class, 'updateStatus'])->name('doctor.appointments.update-status');
        Route::get('/doctor/appointments/{appointment}/prescription', [App\Http\Controllers\Doctor\DoctorAppointmentController::class, 'prescription'])->name('doctor.appointments.prescription');
        Route::post('/doctor/appointments/{appointment}/prescription', [App\Http\Controllers\Doctor\DoctorAppointmentController::class, 'storePrescription'])->name('doctor.appointments.prescription.store');

        // Schedule Management
        Route::get('/doctor/schedule', [App\Http\Controllers\Doctor\DoctorScheduleController::class, 'index'])->name('doctor.schedule.index');
        Route::post('/doctor/schedule', [App\Http\Controllers\Doctor\DoctorScheduleController::class, 'storeSchedule'])->name('doctor.schedule.store');
        Route::delete('/doctor/schedule/{schedule}', [App\Http\Controllers\Doctor\DoctorScheduleController::class, 'destroySchedule'])->name('doctor.schedule.destroy');
        Route::post('/doctor/break', [App\Http\Controllers\Doctor\DoctorScheduleController::class, 'storeBreak'])->name('doctor.break.store');
        Route::delete('/doctor/break/{break}', [App\Http\Controllers\Doctor\DoctorScheduleController::class, 'destroyBreak'])->name('doctor.break.destroy');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Doctor Management Routes
        Route::get('/admin/doctors', [App\Http\Controllers\DoctorController::class, 'index'])->name('admin.doctors.index');
        Route::get('/admin/doctors/create', [App\Http\Controllers\DoctorController::class, 'create'])->name('admin.doctors.create');
        Route::post('/admin/doctors', [App\Http\Controllers\DoctorController::class, 'store'])->name('admin.doctors.store');
        Route::get('/admin/doctors/{doctor}/edit', [App\Http\Controllers\DoctorController::class, 'edit'])->name('admin.doctors.edit');
        Route::put('/admin/doctors/{doctor}', [App\Http\Controllers\DoctorController::class, 'update'])->name('admin.doctors.update');

        // Leave Management Routes
        Route::get('/admin/leaves', [App\Http\Controllers\Admin\AdminLeaveController::class, 'index'])->name('admin.leaves.index');
        Route::post('/admin/leaves', [App\Http\Controllers\Admin\AdminLeaveController::class, 'store'])->name('admin.leaves.store');
        Route::post('/admin/leaves/{leave}/approve', [App\Http\Controllers\Admin\AdminLeaveController::class, 'approve'])->name('admin.leaves.approve');
        Route::post('/admin/leaves/{leave}/reject', [App\Http\Controllers\Admin\AdminLeaveController::class, 'reject'])->name('admin.leaves.reject');

        // Branch Management Routes
        Route::resource('/admin/branches', App\Http\Controllers\BranchController::class, ['as' => 'admin']);

        // Appointment Management Routes
        Route::get('/admin/appointments', [App\Http\Controllers\Admin\AdminAppointmentController::class, 'index'])->name('admin.appointments.index');
        Route::get('/admin/appointments/reports', [App\Http\Controllers\Admin\AdminAppointmentController::class, 'reports'])->name('admin.appointments.reports');
        Route::post('/admin/appointments/{appointment}/approve-reschedule', [App\Http\Controllers\Admin\AdminAppointmentController::class, 'approveReschedule'])->name('admin.appointments.approve_reschedule');
        Route::post('/admin/appointments/{appointment}/reject-reschedule', [App\Http\Controllers\Admin\AdminAppointmentController::class, 'rejectReschedule'])->name('admin.appointments.reject_reschedule');
        Route::get('/admin/booking/create', [App\Http\Controllers\Admin\AdminBookingController::class, 'create'])->name('admin.booking.create');
        Route::post('/admin/booking/store', [App\Http\Controllers\Admin\AdminBookingController::class, 'store'])->name('admin.booking.store');

        // Notification Routes
        Route::get('/notifications/read', function () {
            auth()->user()->unreadNotifications->markAsRead();
            return back();
        })->name('notifications.read');

        // Doctor Schedule Management (Admin Overrides)
        Route::get('/admin/doctors/{doctor}/schedule', [App\Http\Controllers\Admin\AdminDoctorScheduleController::class, 'index'])->name('admin.doctors.schedule');
        Route::post('/admin/doctors/{doctor}/schedule', [App\Http\Controllers\Admin\AdminDoctorScheduleController::class, 'storeSchedule'])->name('admin.doctors.schedule.store');
        Route::delete('/admin/doctors/schedule/{schedule}', [App\Http\Controllers\Admin\AdminDoctorScheduleController::class, 'destroySchedule'])->name('admin.doctors.schedule.destroy');
        Route::post('/admin/doctors/{doctor}/break', [App\Http\Controllers\Admin\AdminDoctorScheduleController::class, 'storeBreak'])->name('admin.doctors.break.store');
        Route::delete('/admin/doctors/break/{break}', [App\Http\Controllers\Admin\AdminDoctorScheduleController::class, 'destroyBreak'])->name('admin.doctors.break.destroy');
    });
});
