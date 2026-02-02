<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Primary Test Patient
        $primaryUser = User::create([
            'name' => 'Test Patient',
            'email' => 'patient@healthapp.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);

        $primaryUser->patient()->create([
            'phone' => '01711223344',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'blood_group' => 'O+',
            'address' => 'Dhaka, Bangladesh',
            'is_profile_complete' => true,
        ]);

        // 2. Multiple Random Patients
        for ($i = 1; $i <= 5; $i++) {
            $user = User::create([
                'name' => fake()->name(),
                'email' => "patient{$i}@healthapp.com",
                'password' => Hash::make('password'),
                'role' => 'patient',
            ]);

            $user->patient()->create([
                'phone' => fake()->phoneNumber(),
                'date_of_birth' => fake()->date('Y-m-d', '-20 years'),
                'gender' => fake()->randomElement(['male', 'female', 'other']),
                'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
                'address' => fake()->address(),
                'is_profile_complete' => true,
            ]);
        }
    }
}
