<?php

namespace Database\Factories;

use App\Models\Quester;
use App\Models\Guild;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuesterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'username' => fake()->userName(),
            'age' => fake()->numberBetween(18, 60),
            'guild_id' => Guild::inRandomOrder()->first()->id,
            'user_id' => User::factory(),
        ];
    }
}
