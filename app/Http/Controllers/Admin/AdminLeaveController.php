<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DoctorLeave;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AdminLeaveController extends Controller
{
    public function index()
    {
        $leaves = DoctorLeave::with('doctor.user')->latest()->paginate(15);
        return view('admin.leaves.index', compact('leaves'));
    }

    public function approve(DoctorLeave $leave)
    {
        $leave->update(['status' => 'approved']);
        return back()->with('success', 'Leave request approved.');
    }

    public function reject(DoctorLeave $leave)
    {
        $leave->update(['status' => 'rejected']);
        return back()->with('success', 'Leave request rejected.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        DoctorLeave::create([
            'doctor_id' => $request->doctor_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'approved' // Admin added leaves are auto-approved
        ]);

        return back()->with('success', 'Leave recorded successfully.');
    }
}
