<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\LotteryGameMatch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LotteryGameMatchUserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::query()->get()->random()->first()->getId(),
            'lottery_game_match_id' => LotteryGameMatch::query()->get()->random()->first()->getId(),
        ];
    }
}
