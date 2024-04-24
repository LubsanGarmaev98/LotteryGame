<?php

namespace App\Providers;

use App\Modules\Auth\AuthModuleServiceProvider;
use App\Modules\LotteryGame\LotteryGameModuleProvider;
use App\Modules\User\UserModuleServiceProvider;
use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(AuthModuleServiceProvider::class);
        $this->app->register(UserModuleServiceProvider::class);
        $this->app->register(LotteryGameModuleProvider::class);
    }

    public function boot(): void
    {

    }
}
