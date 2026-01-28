<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@healthapp.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Doctor
        User::create([
            'name' => 'Dr. Smith',
            'email' => 'doctor@healthapp.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        // Patient
        User::create([
            'name' => 'John Doe',
            'email' => 'patient@healthapp.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);
    }
}
