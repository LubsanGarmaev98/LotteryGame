<?php

namespace App\Modules\User\Http\Controllers;

use App\Modules\User\Services\UserService;
use Illuminate\Http\JsonResponse;

class GetAllController
{
    public function __construct(
        private UserService $userService
    )
    {
    }

    public function __invoke(): JsonResponse
    {
        return response()->json([
           'data' => $this->userService->getAll()
        ]);
    }
}
