<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->text(2000),
            'limit' => $this->faker->numberBetween(1, 100),
            'starts_at' => Carbon::now()->addDays(rand(1, 90)),
            'image_path' => null,
        ];
    }
}
