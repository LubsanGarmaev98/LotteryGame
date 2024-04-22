<?php

namespace App\Common\Routes;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

abstract class AbstractRoutes extends RouteServiceProvider
{
    public function boot(): void
    {
        $this->routes(function () {
           Route::middleware($this->getModuleMiddleware())->group(function () {
               $this->defaultRoutes();
           });
        });
    }

    private function defaultRoutes(): void
    {
        Route::prefix($this->getModulePrefix())->group(function () {
            $this->registerRoutes();
        });
    }

    abstract protected function getModulePrefix(): string;

    abstract protected function registerRoutes(): void;

    abstract protected function getModuleMiddleware(): array;
}
