<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
class QuestFactory extends Factory

{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->sentence(),
            'difficulty' => fake()->numberBetween(1, 5),
            'exp_reward' => fake()->numberBetween(100, 1000),
            'user_id' => User::factory(),
        ];
    }
}
