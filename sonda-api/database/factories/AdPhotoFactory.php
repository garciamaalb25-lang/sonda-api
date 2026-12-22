<?php

namespace Database\Factories;

use App\Models\Ad;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdPhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'url' => 'https://picsum.photos/seed/'.fake()->numberBetween(1, 1000).'/640/480',
            'ad_id' => Ad::factory(),
        ];
    }
}
