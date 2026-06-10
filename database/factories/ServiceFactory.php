<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Consultation generale', 'Cardiologie', 'Dermatologie', 'Pediatrie', 'Controle']),
            'description' => fake()->sentence(),
            'duration_minutes' => fake()->randomElement([20, 30, 45, 60]),
            'price' => fake()->randomFloat(2, 150, 600),
        ];
    }
}
