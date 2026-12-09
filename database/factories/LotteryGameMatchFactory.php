<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\LotteryGame;
use Illuminate\Database\Eloquent\Factories\Factory;

class LotteryGameMatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_id' => LotteryGame::query()->get()->random()->first()->getId(),
            'start_date' => $this->faker->dateTime(),
        ];
    }
}
