<?php

namespace App\Modules\LotteryGame;

use App\Modules\LotteryGame\Repositories\LotteryGameRepository;
use App\Modules\LotteryGame\Repositories\LotteryGameRepositoryInterface;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;

class Repository extends RouteServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LotteryGameRepositoryInterface::class, LotteryGameRepository::class);
    }
}
