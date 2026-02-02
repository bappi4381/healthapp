<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;

class DoctorController extends Controller
{
    /**
     * Display a listing of doctors.
     */
    public function index()
    {
        $doctors = Doctor::with('user', 'branches')->latest()->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new doctor.
     */
    public function create()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('admin.doctors.create', compact('branches'));
    }

    /**
     * Store a newly created doctor in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'specialization' => ['required', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
            'branches' => ['required', 'array', 'min:1'],
            'branches.*' => ['exists:branches,id'],
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. Create User
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => $request->password,
                    'role' => 'doctor',
                ]);

                // 2. Create Doctor Profile
                $doctor = Doctor::create([
                    'user_id' => $user->id,
                    'specialization' => $request->specialization,
                    'qualification' => $request->qualification,
                    'experience_years' => $request->experience_years,
                    'consultation_fee' => $request->consultation_fee ?? 0,
                    'status' => true,
                ]);

                // 3. Attach Branches
                $doctor->branches()->attach($request->branches);

                // 4. Send Credentials Email
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\DoctorCredentialsMail($user, $request->password));
            });

            return redirect()->route('admin.dashboard')->with('success', 'Doctor created successfully.');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create doctor: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Doctor $doctor)
    {
        $branches = Branch::where('is_active', true)->get();
        return view('admin.doctors.edit', compact('doctor', 'branches'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$doctor->user_id],
            'specialization' => ['required', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
            'max_daily_appointments' => ['required', 'integer', 'min:1'],
            'is_suspended' => ['required', 'boolean'],
            'status' => ['required', 'boolean'],
            'branches' => ['required', 'array', 'min:1'],
            'branches.*' => ['exists:branches,id'],
        ]);

        try {
            DB::transaction(function () use ($request, $doctor) {
                // Update User
                $doctor->user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);

                // Update Doctor Profile
                $doctor->update([
                    'specialization' => $request->specialization,
                    'qualification' => $request->qualification,
                    'experience_years' => $request->experience_years,
                    'consultation_fee' => $request->consultation_fee,
                    'max_daily_appointments' => $request->max_daily_appointments,
                    'is_suspended' => $request->is_suspended,
                    'status' => $request->status,
                ]);

                // Sync Branches
                $doctor->branches()->sync($request->branches);
            });

            return redirect()->route('admin.doctors.index')->with('success', 'Doctor updated successfully.');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update doctor: ' . $e->getMessage())->withInput();
        }
    }
}
