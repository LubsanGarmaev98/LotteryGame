<?php

namespace App\Modules\LotteryGame;

use App\Common\Routes\AbstractRoutes;
use App\Modules\LotteryGame\Http\Controllers\GetListLotteryGameController;
use Illuminate\Support\Facades\Route;

class Routes extends AbstractRoutes
{

    protected function getModulePrefix(): string
    {
        return 'lottery-games';
    }

    protected function registerRoutes(): void
    {
        Route::get('', GetListLotteryGameController::class);
    }

    protected function getModuleMiddleware(): array
    {
        return [

        ];
    }
}
