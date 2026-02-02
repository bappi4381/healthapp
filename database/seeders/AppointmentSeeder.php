<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Branch;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = Doctor::all();
        $patients = Patient::all();
        $branches = Branch::all();

        if ($doctors->isEmpty() || $patients->isEmpty() || $branches->isEmpty()) {
            return;
        }

        // Create 2 pending appointments
        for ($i = 0; $i < 2; $i++) {
            $doctor = $doctors->random();
            $branch = $doctor->branches->random();
            
            Appointment::create([
                'patient_id' => $patients->random()->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $branch->id,
                'appointment_date' => now()->addDays(rand(1, 5))->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '10:20:00',
                'status' => 'pending',
                'symptoms' => 'General health checkup',
            ]);
        }

        // Create 2 confirmed appointments
        for ($i = 0; $i < 2; $i++) {
            $doctor = $doctors->random();
            $branch = $doctor->branches->random();
            
            Appointment::create([
                'patient_id' => $patients->random()->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $branch->id,
                'appointment_date' => now()->addDays(rand(1, 3))->toDateString(),
                'start_time' => '11:00:00',
                'end_time' => '11:20:00',
                'status' => 'confirmed',
                'symptoms' => 'Post-op consultation',
            ]);
        }

        // Create 2 completed appointments
        for ($i = 0; $i < 2; $i++) {
            $doctor = $doctors->random();
            $branch = $doctor->branches->random();
            
            Appointment::create([
                'patient_id' => $patients->random()->id,
                'doctor_id' => $doctor->id,
                'branch_id' => $branch->id,
                'appointment_date' => now()->subDays(rand(1, 5))->toDateString(),
                'start_time' => '09:00:00',
                'end_time' => '09:20:00',
                'status' => 'completed',
                'symptoms' => 'Routine follow-up',
            ]);
        }
    }
}
