<?php

namespace App\Modules\Auth\Http\Controllers;

use App\Modules\Auth\Http\Requests\LoginUserRequest;
use Illuminate\Http\JsonResponse;

class LoginController
{
    public function __construct()
    {
    }

    public function __invoke(LoginUserRequest $request): JsonResponse
    {
        if (!$token = auth()->attempt($request->getDTO()->getParams())) {
            return response()->json([
                'error' => 'Unauthorized'
            ], 401);
        }

        header('Authorization:' . $token);

        return response()->json([
                'token_type' => 'Bearer',
                'expires_in' => auth()->factory()->getTTL() * 60
            ]);
    }
}
