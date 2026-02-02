<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specializations = [
            'Cardiology', 'Neurology', 'Dermatology', 'Pediatrics', 
            'Orthopedics', 'Gynecology', 'Psychiatry', 'Ophthalmology',
            'Gastroenterology', 'Endocrinology'
        ];

        $qualifications = ['MBBS, MD', 'MBBS, MS', 'MBBS, FCPS', 'MBBS, DGO', 'MBBS, MRCP'];

        $branches = Branch::all();

        if ($branches->isEmpty()) {
            return;
        }

        foreach ($specializations as $index => $specialty) {
            $name = "Dr. " . fake()->name();
            $email = "doctor" . ($index + 1) . "@healthapp.com";

            // Create User
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'email_verified_at' => now(),
            ]);

            // Create Doctor Profile
            $doctor = Doctor::create([
                'user_id' => $user->id,
                'specialization' => $specialty,
                'qualification' => $qualifications[array_rand($qualifications)],
                'experience_years' => rand(5, 25),
                'consultation_fee' => rand(500, 2000),
                'status' => true,
            ]);

            // Attach 1-2 random branches
            $randomBranches = $branches->random(rand(1, 2))->pluck('id');
            $doctor->branches()->attach($randomBranches);

            // Create default schedules for each attached branch
            foreach ($randomBranches as $branchId) {
                foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day) {
                    \App\Models\DoctorSchedule::create([
                        'doctor_id' => $doctor->id,
                        'branch_id' => $branchId,
                        'day_of_week' => $day,
                        'start_time' => '09:00:00',
                        'end_time' => '17:00:00',
                        'slot_duration' => 30,
                    ]);
                }
            }
        }
    }
}
