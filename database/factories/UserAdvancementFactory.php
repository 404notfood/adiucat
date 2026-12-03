<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserAdvancement;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserAdvancementFactory extends Factory
{
    protected $model = UserAdvancement::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'level' => fake()->numberBetween(1, 7),
            'step' => fake()->numberBetween(1, 11),
        ];
    }
}
