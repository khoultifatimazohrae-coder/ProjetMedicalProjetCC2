<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Cabinet',
            'email' => 'admin@cabinet.test',
            'role' => 'doctor',
            'password' => Hash::make('password'),
        ]);

        $patient = User::factory()->create([
            'name' => 'Patient Demo',
            'email' => 'patient@cabinet.test',
            'role' => 'patient',
            'password' => Hash::make('password'),
        ]);

        $doctors = User::factory(3)->create(['role' => 'doctor']);
        $patients = User::factory(5)->create(['role' => 'patient'])->push($patient);
        $allDoctors = $doctors->push($admin);
        $services = Service::factory(5)->create();

        Appointment::factory(20)->create([
            'patient_id' => fn () => $patients->random()->id,
            'doctor_id' => fn () => $allDoctors->random()->id,
            'service_id' => fn () => $services->random()->id,
        ]);
    }
}
