<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use App\Models\Appointment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function download(Appointment $appointment)
    {
        // Authorization: Ensure the appointment belongs to the logged-in patient
        if ($appointment->patient_id !== Auth::user()->patient->id) {
            abort(403);
        }

        $prescription = $appointment->prescription;

        if (!$prescription) {
            return back()->with('error', 'Prescription not found yet.');
        }

        $pdf = Pdf::loadView('patient.prescriptions.pdf', compact('appointment', 'prescription'));
        
        return $pdf->download('prescription-BK-' . str_pad($appointment->id, 5, '0', STR_PAD_LEFT) . '.pdf');
    }
}
