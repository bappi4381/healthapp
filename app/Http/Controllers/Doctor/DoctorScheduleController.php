<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use App\Models\DoctorBreak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorScheduleController extends Controller
{
    public function index()
    {
        $doctor = Auth::user()->doctor;
        $schedules = $doctor->schedules()->with('branch')->get();
        $breaks = $doctor->breaks;
        $branches = $doctor->branches;

        return view('doctor.schedule.index', compact('schedules', 'breaks', 'branches'));
    }

    public function storeSchedule(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'slot_duration' => 'required|integer|min:5|max:60',
        ]);

        $doctor = Auth::user()->doctor;

        DoctorSchedule::updateOrCreate(
            [
                'doctor_id' => $doctor->id,
                'branch_id' => $request->branch_id,
                'day_of_week' => $request->day_of_week,
            ],
            $request->all()
        );

        return back()->with('success', 'Schedule updated successfully!');
    }

    public function storeBreak(Request $request)
    {
        $request->validate([
            'day_of_week' => 'required|string',
            'break_start' => 'required',
            'break_end' => 'required',
        ]);

        $doctor = Auth::user()->doctor;

        DoctorBreak::updateOrCreate(
            [
                'doctor_id' => $doctor->id,
                'day_of_week' => $request->day_of_week,
            ],
            $request->all()
        );

        return back()->with('success', 'Break updated successfully!');
    }

    public function destroySchedule(DoctorSchedule $schedule)
    {
        if ($schedule->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        $schedule->delete();
        return back()->with('success', 'Schedule removed.');
    }

    public function destroyBreak(DoctorBreak $break)
    {
        if ($break->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        $break->delete();
        return back()->with('success', 'Break removed.');
    }
}
