<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            PlaySeeder::class,
            ActorSeeder::class,
            PerformanceSeeder::class,
        ]);
    }
}
