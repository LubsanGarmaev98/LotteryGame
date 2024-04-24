<?php

namespace App\Modules\LotteryGame\database\seeders;

use App\Modules\LotteryGame\Models\LotteryGame;
use App\Modules\LotteryGame\Models\LotteryGameMatch;
use App\Modules\LotteryGame\Models\LotteryGameMatchUser;
use Illuminate\Database\Seeder;

class LotteryGameModuleSeed extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        dd('seeedddd');
//        LotteryGame::factory(20)->create();
//        LotteryGameMatch::factory(100)->create();
//        LotteryGameMatchUser::factory(100)->create();
    }
}
