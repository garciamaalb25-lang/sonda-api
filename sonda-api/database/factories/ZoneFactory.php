<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ZoneFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->city(),
            'province' => fake()->randomElement(['Huelva', 'Cádiz', 'Málaga', 'Granada', 'Almería']),
            'latitude' => fake()->latitude(36, 37.5),
            'longitude' => fake()->longitude(-7.5, -1.6),
        ];
    }
}
