<?php

namespace Database\Factories;

use App\Models\Spot;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Eloquent\Factories\Factory;

class SeaReportFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'date' => fake()->date(),
            'visibility' => fake()->randomFloat(2, 1, 25),
            'water_temperature' => fake()->randomFloat(1, 13, 26),
            'wind_direction' => fake()->randomElement(['N', 'NE', 'E', 'SE', 'S', 'SO', 'O', 'NO']),
            'wave_height' => fake()->randomFloat(2, 0, 3),
            'comment' => fake()->sentence(),
            'zone_id' => Zone::factory(),
            'spot_id' => Spot::factory(),
            'user_id' => User::factory(),
        ];
    }
}
