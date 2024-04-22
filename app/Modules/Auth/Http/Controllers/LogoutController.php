<?php

namespace App\Modules\Auth\Http\Controllers;

use Illuminate\Http\JsonResponse;

class LogoutController
{
    public function __invoke(): JsonResponse
    {
        auth()->logout();

        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }
}
