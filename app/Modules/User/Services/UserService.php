<?php

namespace App\Modules\User\Services;

use App\Modules\User\DTO\RegistrationDTO;
use App\Modules\User\DTO\UpdateDTO;
use App\Modules\User\Models\User;
use App\Modules\User\Repositories\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    )
    {
    }

    public function create(RegistrationDTO $DTO): ?User
    {
        return $this->userRepository->create($DTO);
    }

    public function update(UpdateDTO $DTO): bool
    {
        return $this->userRepository->update($DTO);
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function getAll(): Collection
    {
        return $this->userRepository->getAll();
    }
}
