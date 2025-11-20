<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Performance;
use App\Models\Play;
use App\Models\Actor;

class PerformanceSeeder extends Seeder
{
    public function run()
    {
        
        $plays = Play::all();
        if ($plays->isEmpty()) {
            $plays = Play::factory()->count(4)->create();
        }

        foreach ($plays as $play) {
            $performances = Performance::factory()->count(2)->create(['play_id' => $play->id]);


            $actors = Actor::inRandomOrder()->take(4)->pluck('id');
            foreach ($performances as $performance) {
                foreach ($actors as $actorId) {
                    $performance->actors()->attach($actorId, [
                        'role_name' => 'Role ' . rand(1,10)
                    ]);
                }
            }
        }
    }
}
