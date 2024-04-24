<?php

namespace App\Modules\LotteryGame\Http\Controllers;

use App\Modules\LotteryGame\Models\LotteryGame;
use App\Modules\LotteryGame\Services\LotteryGameService;
use Illuminate\Http\JsonResponse;

class GetListLotteryGameController
{
    public function __construct(
        private LotteryGameService $lotteryGameService
    )
    {
    }

    public function __invoke($request): JsonResponse
    {
//        $lotteryGames = LotteryGame::with('getMatches')->get();

        $data = $this->lotteryGameService->getWithPagination();

        return response()->json([
            'data' => $lotteryGames
        ]);
    }
}
