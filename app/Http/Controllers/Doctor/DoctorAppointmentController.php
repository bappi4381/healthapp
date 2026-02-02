<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DoctorAppointmentController extends Controller
{
    /**
     * Display a listing of appointments for the logged-in doctor.
     */
    public function index()
    {
        $doctor = Auth::user()->doctor;
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->with('patient.user', 'branch')
            ->orderBy('appointment_date', 'asc')
            ->get();

        return view('doctor.appointments.index', compact('appointments'));
    }

    /**
     * Display the specified appointment details.
     */
    public function show(Appointment $appointment)
    {
        // Ensure the appointment belongs to this doctor
        if ($appointment->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        $appointment->load('patient.user', 'branch', 'prescription');
        return view('doctor.appointments.show', compact('appointment'));
    }

    /**
     * Update the status of an appointment (confirm/cancel).
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        if ($appointment->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed',
        ]);

        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Appointment status updated to ' . $request->status);
    }

    /**
     * Show the prescription form.
     */
    public function prescription(Appointment $appointment)
    {
        if ($appointment->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        return view('doctor.appointments.prescription', compact('appointment'));
    }

    /**
     * Store the prescription and complete the appointment.
     */
    public function storePrescription(Request $request, Appointment $appointment)
    {
        if ($appointment->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        $request->validate([
            'diagnosis' => 'required|string',
            'medicines' => 'required|array|min:1',
            'medicines.*.name' => 'required|string',
            'medicines.*.dosage' => 'required|string',
            'medicines.*.duration' => 'required|string',
            'instructions' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($request, $appointment) {
                // Create Prescription
                Prescription::create([
                    'appointment_id' => $appointment->id,
                    'diagnosis' => $request->diagnosis,
                    'medicines' => $request->medicines,
                    'instructions' => $request->instructions,
                ]);

                // Update Appointment Status
                $appointment->update(['status' => 'completed']);
            });

            return redirect()->route('doctor.appointments.index')->with('success', 'Prescription saved and appointment completed.');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to save prescription: ' . $e->getMessage())->withInput();
        }
    }
}
