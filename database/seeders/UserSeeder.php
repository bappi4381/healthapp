<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Doctor
        $doctorUser = User::create([
            'name' => 'Dr. Smith',
            'email' => 'doctor@healthapp.com',
            'password' => 'password',
            'role' => 'doctor',
        ]);

        $doctorUser->doctor()->create([
            'specialization' => 'General Physician',
            'qualification' => 'MBBS, FCPS',
            'experience_years' => 10,
            'consultation_fee' => 500,
            'status' => true,
        ]);

        // Patient
        $patientUser = User::create([
            'name' => 'John Doe',
            'email' => 'patient@healthapp.com',
            'password' => 'password',
            'role' => 'patient',
        ]);

        $patientUser->patient()->create([
            'is_profile_complete' => false,
        ]);
    }
}
