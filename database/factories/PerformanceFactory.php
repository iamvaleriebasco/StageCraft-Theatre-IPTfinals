<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Play;

class PerformanceFactory extends Factory
{
    protected $model = \App\Models\Performance::class;

    public function definition()
    {
        return [
            'play_id' => Play::factory(),
            'starts_at' => $this->faker->dateTimeBetween('+1 days', '+2 months'),
            'venue' => $this->faker->company . ' Theatre',
            'available_seats' => $this->faker->numberBetween(50, 300),
            'ticket_price' => $this->faker->randomFloat(2, 0, 150),
            'notes' => $this->faker->sentence,
        ];
    }
}
