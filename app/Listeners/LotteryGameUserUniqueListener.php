<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\BeforeLotteryGameUserSaved;
use App\Models\LotteryGameMatchUser;

class LotteryGameUserUniqueListener
{
    public function handle(BeforeLotteryGameUserSaved $event): void
    {
        $lotteryGameUser = LotteryGameMatchUser::query()
            ->where('user_id', '=', $event->lotteryGameMatchUser->user_id)
            ->where('lottery_game_match_id', '=', $event->lotteryGameMatchUser->lottery_game_match_id)
            ->first();

        //TODO Доделать логику Listener
//        if(!empty($lotteryGameUser))
//        {
//
//        }
    }
}
