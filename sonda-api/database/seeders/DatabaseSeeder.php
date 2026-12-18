<?php

namespace Database\Seeders;

use App\Models\Ad;
use App\Models\AdPhoto;
use App\Models\Forecast;
use App\Models\License;
use App\Models\Meetup;
use App\Models\SeaReport;
use App\Models\Spot;
use App\Models\Tide;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'admin',
        ]);

        $users = User::factory(5)->create()->push($admin);
        $zones = Zone::factory(4)->create();

        $users->each(fn (User $user) => License::factory()->create(['user_id' => $user->id]));

        $zones->each(function (Zone $zone) use ($users) {
            Forecast::factory(3)->create(['zone_id' => $zone->id])->each(
                fn (Forecast $forecast) => Tide::factory(4)->create(['forecast_id' => $forecast->id])
            );

            Spot::factory(2)->create([
                'zone_id' => $zone->id,
                'user_id' => $users->random()->id,
            ])->each(function (Spot $spot) use ($zone, $users) {
                SeaReport::factory(2)->create([
                    'zone_id' => $zone->id,
                    'spot_id' => $spot->id,
                    'user_id' => $users->random()->id,
                ]);

                $meetup = Meetup::factory()->create([
                    'spot_id' => $spot->id,
                    'user_id' => $users->random()->id,
                ]);
                $meetup->participants()->attach($users->random(2)->pluck('id'));
            });
        });

        $users->each(function (User $user) {
            Ad::factory(2)->create(['user_id' => $user->id])->each(
                fn (Ad $ad) => AdPhoto::factory(2)->create(['ad_id' => $ad->id])
            );
        });
    }
}
