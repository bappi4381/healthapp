<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Branch;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalDoctors = Doctor::count();
        $activeDoctors = Doctor::where('status', true)->where('is_suspended', false)->count();
        $totalPatients = Patient::count();
        $totalBranches = Branch::count();
        $totalAppointments = Appointment::count();

        // AI vs Direct Ratio
        $aiAppointments = Appointment::where('appointment_type', 'AI')->count();
        $directAppointments = Appointment::where('appointment_type', 'Direct')->count();
        $followUpAppointments = Appointment::where('appointment_type', 'Follow-up')->count();

        $aiRatio = $totalAppointments > 0 ? round(($aiAppointments / $totalAppointments) * 100, 1) : 0;

        // Cancellation Rate
        $cancelledCount = Appointment::where('status', 'cancelled')->count();
        $cancellationRate = $totalAppointments > 0 ? round(($cancelledCount / $totalAppointments) * 100, 1) : 0;

        // Per Doctor Workload (Top 5)
        $doctorWorkload = Doctor::withCount('appointments')
            ->with('user')
            ->orderBy('appointments_count', 'desc')
            ->take(5)
            ->get();

        // Recent Activity
        $recentAppointments = Appointment::with(['patient.user', 'doctor.user', 'branch'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalDoctors', 'activeDoctors', 'totalPatients', 'totalBranches', 
            'totalAppointments', 'aiAppointments', 'directAppointments', 
            'followUpAppointments', 'aiRatio', 'cancellationRate', 
            'doctorWorkload', 'recentAppointments'
        ));
    }
}
