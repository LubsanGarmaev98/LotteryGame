<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Random\RandomException;

class LotteryGameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, string|int>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'gamer_count' => $this->getRandomWithStep(5, 25, 5),
            'reward_points' => $this->getRandomWithStep(100, 1000, 50),
        ];
    }

    function getRandomWithStep(int $min, int $max, int $step): int
    {
        $maxSteps = ($max - $min) / $step;

        try {
            $randomInt = random_int(0, (int)$maxSteps);
        } catch (RandomException $e) {
            $randomInt = 0;
        }

        return $min + ($randomInt * $step);
    }
}
