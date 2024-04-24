<?php

namespace Database\Factories;

use App\Modules\LotteryGame\Models\LotteryGame;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\LotteryGame\Models\LotteryGameMatch>
 */
class LotteryGameMatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'game_id' => LotteryGame::get()->random()->id,
            'start_date' => $this->faker->date(),
            'start_time' => $this->faker->time()
        ];
    }
}
