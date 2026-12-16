<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LicenseFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'number' => fake()->bothify('AND-####-??'),
            'type' => fake()->randomElement(['recreativa', 'submarina']),
            'region' => 'Andalucía',
            'issue_date' => fake()->date(),
            'expiration_date' => fake()->dateTimeBetween('now', '+3 years')->format('Y-m-d'),
            'valid' => fake()->boolean(),
            'user_id' => User::factory(),
        ];
    }
}
