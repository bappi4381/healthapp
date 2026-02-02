<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAppointmentController extends Controller
{
    /**
     * Display a global listing of all appointments.
     */
    public function index(Request $request)
    {
        $query = Appointment::with(['patient.user', 'doctor.user', 'branch'])
            ->latest();

        // Optional filtering
        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $appointments = $query->paginate(15);
        $branches = Branch::all();

        return view('admin.appointments.index', compact('appointments', 'branches'));
    }

    /**
     * Show system-wide reports and metrics.
     */
    public function reports()
    {
        $todayAppointments = Appointment::whereDate('created_at', today())->count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        
        $departmentPerformance = Doctor::select('specialization', DB::raw('count(*) as total_doctors'))
            ->withCount(['appointments' => function($q) {
                $q->where('status', 'completed');
            }])
            ->groupBy('specialization')
            ->get();

        $branchStats = Branch::withCount('appointments')->get();

        return view('admin.appointments.reports', compact('todayAppointments', 'completedAppointments', 'departmentPerformance', 'branchStats'));
    }

    public function approveReschedule(Appointment $appointment)
    {
        // $appointment is the NEW pending reschedule request
        $original = Appointment::find($appointment->rescheduled_from_id);
        
        if ($original) {
            $original->update(['status' => 'cancelled', 'cancellation_reason' => 'Rescheduled to ' . $appointment->appointment_date]);
        }
        
        $appointment->update(['status' => 'confirmed']);
        
        return back()->with('success', 'Reschedule request approved. Original appointment cancelled.');
    }

    public function rejectReschedule(Appointment $appointment)
    {
        // $appointment is the NEW pending reschedule request
        $original = Appointment::find($appointment->rescheduled_from_id);
        
        if ($original) {
            $original->update(['status' => 'confirmed']);
        }
        
        $appointment->update(['status' => 'rejected']);
        
        return back()->with('success', 'Reschedule request rejected. Original appointment remains confirmed.');
    }
}
