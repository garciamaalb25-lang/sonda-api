<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'description' => fake()->text(),
            'category' => fake()->randomElement(['neopreno', 'aletas', 'fusiles', 'accesorios']),
            'brand' => fake()->randomElement(['Cressi', 'Mares', 'Omer', 'Beuchat']),
            'price' => fake()->randomFloat(2, 5, 500),
            'condition' => fake()->randomElement(['nuevo', 'como nuevo', 'usado']),
            'city' => fake()->city(),
            'main_photo_url' => 'https://picsum.photos/seed/'.fake()->numberBetween(1, 1000).'/640/480',
            'status' => fake()->randomElement(['activo', 'reservado', 'vendido']),
            'user_id' => User::factory(),
        ];
    }
}
