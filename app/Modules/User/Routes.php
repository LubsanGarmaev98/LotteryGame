<?php

namespace App\Modules\User;

use App\Common\Routes\AbstractRoutes;
use App\Modules\User\Http\Controllers\DeleteController;
use App\Modules\User\Http\Controllers\GetAllController;
use App\Modules\User\Http\Controllers\RegistrationController;
use App\Modules\User\Http\Controllers\UpdateController;
use Illuminate\Support\Facades\Route;

class Routes extends AbstractRoutes
{
    public function getModulePrefix(): string
    {
        return 'users';
    }

    public function registerRoutes(): void
    {
        Route::post('/registrations', RegistrationController::class)
            ->middleware('guest')->withoutMiddleware('jwt.auth');

        //TODO вывести информацию о пользователе, использовать ресурсы

        Route::post('', UpdateController::class);
        Route::delete('', DeleteController::class);
        Route::get('', GetAllController::class)->middleware('isAdmin');
    }

    public function getModuleMiddleware(): array
    {
        return [
          'jwt.auth'
        ];
    }
}
