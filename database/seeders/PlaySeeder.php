<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Play;

class PlaySeeder extends Seeder
{
    public function run()
    {
        Play::factory()->count(6)->create();
    }
}
