<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Events\CreatedUser;
use App\Models\LotteryGame;
use App\Models\LotteryGameMatch;
use App\Models\LotteryGameMatchUser;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Event;

class DatabaseSeeder extends Seeder
{
    private const int COUNT_USERS = 50;
    private const int COUNT_LOTTERY_GAME = 5;
    private const int COUNT_LOTTERY_GAME_MATCH = 20;
    private const int COUNT_LOTTERY_GAME_USER = 100;

    public function run(): void
    {
        // Отключить отправку уведомлений о регистрации новых пользователей
        Event::fake([
            CreatedUser::class,
        ]);

        User::factory(self::COUNT_USERS)->create();
        LotteryGame::factory(self::COUNT_LOTTERY_GAME)->create();
        LotteryGameMatch::factory(self::COUNT_LOTTERY_GAME_MATCH)->create();
        LotteryGameMatchUser::factory(self::COUNT_LOTTERY_GAME_USER)->create();
    }
}
