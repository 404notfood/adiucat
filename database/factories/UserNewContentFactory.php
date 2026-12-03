<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserNewContent;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserNewContentFactory extends Factory
{
    protected $model = UserNewContent::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'escoltar' => false,
            'veure' => false,
            'mapa' => false,
            'bonus' => false,
        ];
    }
}
