<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'exp_points' => fake()->numberBetween(0, 1000),
            'level' => fake()->numberBetween(1, 10),
        ];
    }
}
