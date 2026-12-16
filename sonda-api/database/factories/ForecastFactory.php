<?php

namespace Database\Factories;

use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class ForecastFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'date' => fake()->dateTimeBetween('now', '+7 days')->format('Y-m-d'),
            'visibility' => fake()->randomFloat(2, 1, 25),
            'visibility_level' => fake()->randomElement(['baja', 'media', 'alta']),
            'water_temperature' => fake()->randomFloat(1, 13, 26),
            'air_temperature' => fake()->randomFloat(1, 10, 35),
            'wind_speed' => fake()->randomFloat(2, 0, 40),
            'wind_direction' => fake()->randomElement(['N', 'NE', 'E', 'SE', 'S', 'SO', 'O', 'NO']),
            'wave_height' => fake()->randomFloat(2, 0, 3),
            'suitable' => fake()->boolean(),
            'zone_id' => Zone::factory(),
        ];
    }
}
