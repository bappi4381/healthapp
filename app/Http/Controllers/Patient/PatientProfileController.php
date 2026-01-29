<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $patient = $user->patient ?: $user->patient()->create(['is_profile_complete' => false]);
        return view('patient.profile.edit', compact('user', 'patient'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $patient = $user->patient;

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'required|string|max:5',
        ]);

        $user->update(['name' => $request->name]);
        
        $patient->update([
            'phone' => $request->phone,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'blood_group' => $request->blood_group,
            'is_profile_complete' => true,
        ]);

        return redirect()->route('patient.dashboard')->with('success', 'Profile completed successfully!');
    }
}
