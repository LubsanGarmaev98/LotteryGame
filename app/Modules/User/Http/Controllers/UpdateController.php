<?php

namespace App\Modules\User\Http\Controllers;

use App\Modules\User\Http\Requests\UpdateUserRequest;
use App\Modules\User\Services\UserService;
use Illuminate\Http\JsonResponse;

class UpdateController
{
    public function __construct(
        private UserService $userService
    )
    {
    }

    public function __invoke(UpdateUserRequest $request): JsonResponse
    {
        return response()->json(
            $this->userService->update($request->getDTO())
        );
    }
}
