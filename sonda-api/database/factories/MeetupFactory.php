<?php

namespace Database\Factories;

use App\Models\Spot;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MeetupFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'date_time' => fake()->dateTimeBetween('now', '+1 month'),
            'max_participants' => fake()->numberBetween(2, 10),
            'min_level' => fake()->randomElement(['principiante', 'intermedio', 'avanzado']),
            'status' => fake()->randomElement(['abierta', 'completa', 'cancelada']),
            'meeting_point' => fake()->streetAddress(),
            'description' => fake()->text(),
            'spot_id' => Spot::factory(),
            'user_id' => User::factory(),
        ];
    }
}
