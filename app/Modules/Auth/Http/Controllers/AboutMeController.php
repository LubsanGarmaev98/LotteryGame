<?php

namespace App\Modules\Auth\Http\Controllers;

use Illuminate\Http\JsonResponse;

class AboutMeController
{
    public function __invoke(): JsonResponse
    {
        return response()->json(auth()->user());
    }
}
