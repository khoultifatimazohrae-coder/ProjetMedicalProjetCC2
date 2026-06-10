<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => User::factory()->state(['role' => 'patient']),
            'doctor_id' => User::factory()->state(['role' => 'doctor']),
            'service_id' => Service::factory(),
            'scheduled_at' => fake()->dateTimeBetween('-3 days', '+30 days'),
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
