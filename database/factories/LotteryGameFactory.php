<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\LotteryGame\Models\LotteryGame>
 */
class LotteryGameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'gamer_count' => random_int(1, 30),
            'reward_points' => random_int(100, 1000)
        ];
    }
}
