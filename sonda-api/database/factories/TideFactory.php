<?php

namespace Database\Factories;

use App\Models\Forecast;
use Illuminate\Database\Eloquent\Factories\Factory;

class TideFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['pleamar', 'bajamar']),
            'time' => fake()->time('H:i'),
            'height' => fake()->randomFloat(2, 0, 4),
            'forecast_id' => Forecast::factory(),
        ];
    }
}
