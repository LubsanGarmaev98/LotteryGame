<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Modules\LotteryGame\Models\LotteryGame;
use App\Modules\LotteryGame\Models\LotteryGameMatch;
use App\Modules\LotteryGame\Models\LotteryGameMatchUser;
use App\Modules\User\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::factory(100)->create();
        LotteryGame::factory(20)->create();
        LotteryGameMatch::factory(100)->create();
        LotteryGameMatchUser::factory(100)->create();
    }
}
