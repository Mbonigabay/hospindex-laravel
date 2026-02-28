<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Insurance;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@hospindex.com',
            'role' => 'ADMIN',
        ]);

        // Regular user
        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@hospindex.com',
            'role' => 'USER',
        ]);

        $specialties = Specialty::factory(10)->create();
        $insurances = Insurance::factory(5)->create();

        Hospital::factory(5)->create()->each(function ($hospital) use ($insurances) {
            $hospital->insurances()->attach($insurances->random(2));
        });

        Doctor::factory(20)->create()->each(function ($doctor) use ($specialties) {
            $doctor->specialties()->attach($specialties->random(1));
            $doctor->hospitals()->attach(Hospital::all()->random(1));
        });
    }
}
