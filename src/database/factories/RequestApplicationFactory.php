<?php

namespace Database\Factories;

use App\Models\RequestApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequestApplicationFactory extends Factory
{
    protected $model = RequestApplication::class;

    public function definition()
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'target_date' => $this->faker->date(),
            'reason' => $this->faker->sentence(),
            'applied_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'status' => $this->faker->randomElement(['pending', 'approved']),
        ];
    }
}
