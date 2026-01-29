<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientBookingController extends Controller
{
    public function index()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('patient.symptoms.index', compact('branches'));
    }

    public function predict(Request $request)
    {
        $request->validate([
            'symptoms' => 'required|string|min:5',
            'branch_id' => 'required|exists:branches,id',
        ]);

        $symptoms = strtolower($request->symptoms);
        $prediction = 'General Consultation';
        $specialty = 'General Physician';

        // Mock AI Logic based on keywords
        $mappings = [
            'heart' => ['prediction' => 'Possible Cardiac Issue', 'specialty' => 'Cardiologist'],
            'skin' => ['prediction' => 'Dermatological Condition', 'specialty' => 'Dermatologist'],
            'bone' => ['prediction' => 'Orthopedic Issue', 'specialty' => 'Orthopedic Surgeon'],
            'fever' => ['prediction' => 'Viral Infection', 'specialty' => 'General Physician'],
            'eye' => ['prediction' => 'Ocular Condition', 'specialty' => 'Ophthalmologist'],
            'child' => ['prediction' => 'Pediatric Consultation', 'specialty' => 'Pediatrician'],
            'brain' => ['prediction' => 'Neurological Issue', 'specialty' => 'Neurologist'],
        ];

        foreach ($mappings as $key => $data) {
            if (str_contains($symptoms, $key)) {
                $prediction = $data['prediction'];
                $specialty = $data['specialty'];
                break;
            }
        }

        // Recommend doctors from the selected branch who match the specialty
        $recommendedDoctors = Doctor::where('status', 'active')
            ->where('specialization', 'like', "%$specialty%")
            ->whereHas('branches', function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
            })->get();

        // If no matching specialty in that branch, get any active doctor in that branch
        if ($recommendedDoctors->isEmpty()) {
            $recommendedDoctors = Doctor::where('status', 'active')
                ->whereHas('branches', function ($query) use ($request) {
                    $query->where('branch_id', $request->branch_id);
                })->get();
        }

        return view('patient.symptoms.results', [
            'prediction' => $prediction,
            'symptoms' => $request->symptoms,
            'branch_id' => $request->branch_id,
            'doctors' => $recommendedDoctors,
        ]);
    }

    public function bookForm(Doctor $doctor, Branch $branch)
    {
        return view('patient.booking.form', compact('doctor', 'branch'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'branch_id' => 'required|exists:branches,id',
            'appointment_date' => 'required|date|after:now',
            'symptoms' => 'required|string',
        ]);

        $appointment = Appointment::create([
            'patient_id' => Auth::user()->patient->id,
            'doctor_id' => $request->doctor_id,
            'branch_id' => $request->branch_id,
            'appointment_date' => $request->appointment_date,
            'status' => 'pending',
            'symptoms' => $request->symptoms,
            'ai_prediction' => $request->ai_prediction,
        ]);

        // Send Notification
        Auth::user()->notify(new \App\Notifications\AppointmentBooked($appointment));

        return redirect()->route('patient.dashboard')->with('success', 'Appointment booked successfully!');
    }

    public function history()
    {
        $appointments = Auth::user()->patient->appointments()->latest()->paginate(10);
        return view('patient.appointments.index', compact('appointments'));
    }
}
