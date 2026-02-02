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
    public function center()
    {
        return view('patient.appointments.center');
    }

    public function index()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('patient.symptoms.index', compact('branches'));
    }

    public function directIndex()
    {
        $branches = Branch::where('is_active', true)->get();
        $specialties = Doctor::distinct()->pluck('specialization');
        return view('patient.booking.direct_index', compact('branches', 'specialties'));
    }

    public function selectDoctor(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'specialization' => 'required|string',
        ]);

        $doctors = Doctor::where('status', true)
            ->where('specialization', $request->specialization)
            ->whereHas('branches', function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
            })->get();

        $branch = Branch::find($request->branch_id);

        return view('patient.booking.doctor_select', compact('doctors', 'branch'));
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
        $recommendedDoctors = Doctor::where('status', true)
            ->where('specialization', 'like', "%$specialty%")
            ->whereHas('branches', function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
            })->get();

        // If no matching specialty in that branch, get any active doctor in that branch
        if ($recommendedDoctors->isEmpty()) {
            $recommendedDoctors = Doctor::where('status', true)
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
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required',
            'symptoms' => 'nullable|string',
        ]);

        $appointment = Appointment::create([
            'patient_id' => Auth::user()->patient->id,
            'doctor_id' => $request->doctor_id,
            'branch_id' => $request->branch_id,
            'appointment_date' => $request->appointment_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'pending',
            'appointment_type' => $request->appointment_type ?? 'Direct',
            'symptoms' => $request->symptoms ?? 'Direct Consultation',
            'ai_prediction' => $request->ai_prediction ?? 'Not Applied',
        ]);

        // Send Notification
        Auth::user()->notify(new \App\Notifications\AppointmentBooked($appointment));

        return redirect()->route('patient.dashboard')->with('success', 'Appointment booked successfully for ' . \Carbon\Carbon::parse($request->start_time)->format('h:i A') . '!');
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        if ($appointment->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        $request->validate([
            'cancellation_reason' => 'required|string|max:255',
        ]);

        // Check policy (e.g., 2 hours before)
        if (\Carbon\Carbon::parse($appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->start_time)->subHours(2)->isPast()) {
            return back()->with('error', 'Cancellations must be made at least 2 hours before the appointment.');
        }

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason
        ]);

        return redirect()->route('patient.dashboard')->with('success', 'Appointment cancelled successfully.');
    }

    public function reschedule(Appointment $appointment)
    {
        if ($appointment->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        // Check policy
        if (\Carbon\Carbon::parse($appointment->appointment_date->format('Y-m-d') . ' ' . $appointment->start_time)->subHours(2)->isPast()) {
            return back()->with('error', 'Rescheduling must be requested at least 2 hours before the appointment.');
        }

        $doctor = $appointment->doctor;
        $branch = $appointment->branch;
        $isReschedule = true;

        return view('patient.booking.form', compact('doctor', 'branch', 'appointment', 'isReschedule'));
    }

    public function storeReschedule(Request $request, Appointment $appointment)
    {
        if ($appointment->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        // Instead of updating, we follow the pattern of "Requesting"
        $appointment->update([
            'status' => 'reschedule_requested'
        ]);

        // Create the new potential appointment linked to the old one
        $newAppointment = Appointment::create([
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id,
            'branch_id' => $appointment->branch_id,
            'appointment_date' => $request->appointment_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'pending', // Waiting for admin to confirm reschedule? 
            'appointment_type' => $appointment->appointment_type,
            'rescheduled_from_id' => $appointment->id,
            'symptoms' => $appointment->symptoms,
            'ai_prediction' => $appointment->ai_prediction,
        ]);

        return redirect()->route('patient.dashboard')->with('success', 'Reschedule request submitted successfully!');
    }

    public function history()
    {
        $appointments = Auth::user()->patient->appointments()->latest()->paginate(10);
        return view('patient.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        // Authorization
        if ($appointment->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        return view('patient.appointments.show', compact('appointment'));
    }
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'branch_id' => 'required|exists:branches,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $doctor = Doctor::findOrFail($request->doctor_id);
        $date = \Carbon\Carbon::parse($request->date);
        $dayName = $date->format('l');

        $schedule = $doctor->schedules()
            ->where('branch_id', $request->branch_id)
            ->where('day_of_week', $dayName)
            ->first();

        if (!$schedule) {
            return response()->json(['slots' => [], 'message' => 'Doctor is not available on this day at this branch.']);
        }

        $startTime = \Carbon\Carbon::parse($request->date . ' ' . $schedule->start_time);
        $endTime = \Carbon\Carbon::parse($request->date . ' ' . $schedule->end_time);
        $slotDuration = $schedule->slot_duration;

        $breaks = $doctor->breaks()->where('day_of_week', $dayName)->get();
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $date->toDateString())
            ->where('status', '!=', 'cancelled')
            ->get();

        while ($current->copy()->addMinutes($slotDuration)->lte($endTime)) {
            $slotStart = $current->copy();
            $slotEnd = $current->copy()->addMinutes($slotDuration);

            // Check if slot falls in break
            $status = 'available';
            
            foreach ($breaks as $break) {
                $breakStart = \Carbon\Carbon::parse($request->date . ' ' . $break->break_start);
                $breakEnd = \Carbon\Carbon::parse($request->date . ' ' . $break->break_end);
                
                if ($slotStart->between($breakStart, $breakEnd, false) || $slotEnd->between($breakStart, $breakEnd, false)) {
                    $status = 'closed';
                    break;
                }
            }

            // Check if slot is booked
            if ($status === 'available') {
                $isBooked = $appointments->contains(function ($appointment) use ($slotStart) {
                    return \Carbon\Carbon::parse($appointment->start_time)->format('H:i') === $slotStart->format('H:i');
                });
                if ($isBooked) $status = 'booked';
            }

            // Check for leaves
            $isOnLeave = $doctor->leaves()
                ->where('status', 'approved')
                ->where('start_date', '<=', $date->toDateString())
                ->where('end_date', '>=', $date->toDateString())
                ->exists();
            if ($isOnLeave) $status = 'closed';

            // Check for doctor suspension
            if ($doctor->is_suspended) $status = 'closed';

            // Check if slot is in the past for today
            if ($slotStart->isPast()) $status = 'closed';

            $slots[] = [
                'start' => $slotStart->format('h:i A'),
                'start_raw' => $slotStart->format('H:i:s'),
                'end' => $slotEnd->format('h:i A'),
                'end_raw' => $slotEnd->format('H:i:s'),
                'status' => $status
            ];

            $current->addMinutes($slotDuration);
        }

        return response()->json(['slots' => $slots]);
    }
}
