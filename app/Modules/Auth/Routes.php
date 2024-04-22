<?php

namespace App\Modules\Auth;

use App\Common\Routes\AbstractRoutes;
use App\Modules\Auth\Http\Controllers\AboutMeController;
use App\Modules\Auth\Http\Controllers\LoginController;
use App\Modules\Auth\Http\Controllers\LogoutController;
use App\Modules\Auth\Http\Controllers\RefreshController;
use Illuminate\Support\Facades\Route;

class Routes extends AbstractRoutes
{

    protected function getModulePrefix(): string
    {
        return 'auth';
    }

    protected function registerRoutes(): void
    {
        Route::post('login', LoginController::class);
        Route::post('logout', LogoutController::class);
        Route::post('refresh', RefreshController::class);
        Route::post('me', AboutMeController::class);
    }

    protected function getModuleMiddleware(): array
    {
        return [

        ];
    }
}
