<?php

namespace App\Modules\User\Http\Controllers;

use App\Modules\User\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class DeleteController
{
    public function __construct(
        private UserService $userService
    )
    {
    }

    public function __invoke(): JsonResponse
    {
        return response()->json([
            'success' => $this->userService->delete(Auth::user())
        ]);
    }
}
