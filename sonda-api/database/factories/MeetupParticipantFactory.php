<?php

namespace Database\Factories;

use App\Models\Meetup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MeetupParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'meetup_id' => Meetup::factory(),
            'user_id' => User::factory(),
        ];
    }
}
