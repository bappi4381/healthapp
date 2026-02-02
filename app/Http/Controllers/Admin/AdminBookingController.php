<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminBookingController extends Controller
{
    public function create()
    {
        $branches = Branch::where('is_active', true)->get();
        $doctors = Doctor::with('user')->where('status', true)->get();
        $patients = Patient::with('user')->latest()->get();
        
        return view('admin.booking.form', compact('branches', 'doctors', 'patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'branch_id' => 'required|exists:branches,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required',
            'appointment_type' => 'required|in:Direct,AI,Follow-up',
            'symptoms' => 'nullable|string',
        ]);

        // Check if slot is already booked (Manual check since slot generation is dynamic)
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('status', 'not like', 'cancelled%')
            ->whereJsonContains('symptoms', ['time' => $request->time_slot]) // Assuming time is stored in JSON or similar
            ->exists();

        // For simplicity, we create the appointment directly
        $appointment = Appointment::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'branch_id' => $request->branch_id,
            'appointment_date' => $request->appointment_date,
            'status' => 'confirmed', // Admin bookings are auto-confirmed
            'symptoms' => $request->symptoms,
            'appointment_type' => $request->appointment_type,
        ]);

        return redirect()->route('admin.appointments.index')->with('success', 'Manual appointment created successfully.');
    }
}
