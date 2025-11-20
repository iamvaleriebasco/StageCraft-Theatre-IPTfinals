<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PlayFactory extends Factory
{
    protected $model = \App\Models\Play::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name,
            'description' => $this->faker->paragraph,
            'duration_minutes' => $this->faker->numberBetween(60, 180),
            'genre' => $this->faker->randomElement(['Drama','Comedy','Musical','Tragedy']),
        ];
    }
}
