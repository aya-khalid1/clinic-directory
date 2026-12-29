<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Creates 18 doctor records (exceeds the Phase 2 minimum of 15 main-entity records).
     */
    public function run(): void
    {
        // Generate 18 realistic fictional doctor records using DoctorFactory
        Doctor::factory()->count(18)->create();
    }
}