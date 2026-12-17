<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class SpotFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'latitude' => fake()->latitude(36, 37.5),
            'longitude' => fake()->longitude(-7.5, -1.6),
            'bottom_type' => fake()->randomElement(['roca', 'arena', 'posidonia', 'mixto']),
            'min_depth' => fake()->randomFloat(2, 1, 8),
            'max_depth' => fake()->randomFloat(2, 9, 30),
            'legal_status' => fake()->randomElement(['permitido', 'restringido', 'prohibido']),
            'validated' => fake()->boolean(),
            'access_type' => fake()->randomElement(['orilla', 'barco']),
            'description' => fake()->text(),
            'species' => fake()->randomElement(['dorada, lubina', 'sargo, mero', 'corvina']),
            'zone_id' => Zone::factory(),
            'user_id' => User::factory(),
        ];
    }
}
