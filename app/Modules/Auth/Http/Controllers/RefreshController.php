<?php

namespace App\Modules\Auth\Http\Controllers;

use Illuminate\Http\JsonResponse;

class RefreshController
{
    public function __invoke(): JsonResponse
    {
        header('Authorization:' . auth()->refresh());

        return response()->json([
                'token_type' => 'Bearer',
                'expires_in' => auth()->factory()->getTTL() * 60
            ]);
    }
}
