<?php

namespace App\Modules\User;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider;

class UserModuleServiceProvider extends RouteServiceProvider
{
    public function register(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');

        $this->app->registerDeferredProvider(Repository::class);
        $this->app->registerDeferredProvider(Routes::class);
    }
}
