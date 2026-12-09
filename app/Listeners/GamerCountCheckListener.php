<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Events\BeforeLotteryGameUserSaved;
use App\Models\LotteryGame;
use App\Models\LotteryGameMatch;
use App\Models\LotteryGameMatchUser;

class GamerCountCheckListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(BeforeLotteryGameUserSaved $event): void
    {
        $lotteryGameMatch = LotteryGameMatch::find($event->lotteryGameMatchUser->lottery_game_match_id);
        $lotteryGame = LotteryGame::find($lotteryGameMatch->game_id);

        $lotteryGameUsers =
            LotteryGameMatchUser::where(
                'lottery_game_match_id',
                '=',
                $event->lotteryGameMatchUser->lottery_game_match_id)
            ->get();

        if($lotteryGame->gamer_count <= count($lotteryGameUsers))
        {
            return false;
        }
    }
}
