<?php

namespace App\Modules\User\Http\Controllers;

use App\Modules\User\Http\Requests\RegistrationRequest;
use App\Modules\User\Services\UserService;
use Illuminate\Http\JsonResponse;

class RegistrationController
{
    public function __construct(
        private UserService $userService
    )
    {
    }

    public function __invoke(RegistrationRequest $request): JsonResponse
    {
        dd('wefwefwe');
        return response()->json([
            'data' => $this->userService->create($request->getDTO())
        ]);
    }
}
