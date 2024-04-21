<?php

namespace App\Providers;

use App\Modules\User\UserModuleServiceProvider;
use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(UserModuleServiceProvider::class);
    }

    public function boot(): void
    {

    }
}
