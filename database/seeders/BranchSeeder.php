<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            ['name' => 'Main Branch - DHAKA', 'address' => '123 Dhaka Road', 'phone' => '01700000001'],
            ['name' => 'Chittagong Branch', 'address' => '456 Ctg Road', 'phone' => '01800000002'],
            ['name' => 'Sylhet Branch', 'address' => '789 Sylhet Road', 'phone' => '01900000003'],
        ];

        foreach ($branches as $branch) {
            \App\Models\Branch::create($branch);
        }
    }
}
