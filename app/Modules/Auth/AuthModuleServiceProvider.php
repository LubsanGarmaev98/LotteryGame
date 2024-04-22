<?php

namespace App\Modules\Auth;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider;

class AuthModuleServiceProvider extends RouteServiceProvider
{
    public function register(): void
    {
        $this->app->registerDeferredProvider(Routes::class);
    }
}
