<?php

namespace App\Modules\User\Repositories;

use App\Modules\User\DTO\RegistrationDTO;
use App\Modules\User\DTO\UpdateDTO;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{

    public function create(RegistrationDTO $DTO): ?User
    {
        return User::query()->create([
            'email'     => $DTO->getEmail(),
            'password'  => $DTO->getPassword(),
        ]);
    }

    public function update(UpdateDTO $DTO): bool
    {
        try {
            return User::query()->find($DTO->getUserId())
                ->update([
                    'first_name' => $DTO->getFirstName(),
                    'last_name'  => $DTO->getLastName(),
                ]);
        } catch (\Throwable $exception) {
            dump($exception->getMessage());
        }
    }

    public function getAll(): Collection
    {
        return User::query()->get();
    }
}
