<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\BeforeUpdateLotteryGameMatch;
use App\Models\LotteryGameMatchUser;
use App\Models\User;

class FindWinnerUserLotteryGameMatchListener
{
    public function handle(BeforeUpdateLotteryGameMatch $event): void
    {
        $arrUsersId = [];
        $lotteryGameUsers = LotteryGameMatchUser::query()
            ->where('lottery_game_match_id', '=', $event->lotteryGameMatch->id)
            ->get();
        foreach ($lotteryGameUsers as $item)
        {
            $arrUsersId[] = $item->user_id;
        }
        $winnerUser = User::query()->find($arrUsersId[array_rand($arrUsersId)]);

        $event->lotteryGameMatch->winner_id = $winnerUser->id;
    }
}
