<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\DoctorBreak;
use Illuminate\Http\Request;

class AdminDoctorScheduleController extends Controller
{
    public function index(Doctor $doctor)
    {
        $schedules = $doctor->schedules()->with('branch')->get();
        $breaks = $doctor->breaks;
        $branches = $doctor->branches;

        return view('admin.doctors.schedule', compact('doctor', 'schedules', 'breaks', 'branches'));
    }

    public function storeSchedule(Request $request, Doctor $doctor)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'slot_duration' => 'required|integer|min:5|max:60',
        ]);

        DoctorSchedule::updateOrCreate(
            [
                'doctor_id' => $doctor->id,
                'branch_id' => $request->branch_id,
                'day_of_week' => $request->day_of_week,
            ],
            $request->all()
        );

        return back()->with('success', 'Doctor schedule updated successfully!');
    }

    public function storeBreak(Request $request, Doctor $doctor)
    {
        $request->validate([
            'day_of_week' => 'required|string',
            'break_start' => 'required',
            'break_end' => 'required',
        ]);

        DoctorBreak::updateOrCreate(
            [
                'doctor_id' => $doctor->id,
                'day_of_week' => $request->day_of_week,
            ],
            $request->all()
        );

        return back()->with('success', 'Doctor break updated successfully!');
    }

    public function destroySchedule(DoctorSchedule $schedule)
    {
        $schedule->delete();
        return back()->with('success', 'Schedule removed.');
    }

    public function destroyBreak(DoctorBreak $break)
    {
        $break->delete();
        return back()->with('success', 'Break removed.');
    }
}
