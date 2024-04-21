<?php

namespace App\Modules\User\Repositories;

use App\Modules\User\DTO\RegistrationDTO;
use App\Modules\User\DTO\UpdateDTO;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function create(RegistrationDTO $DTO): ?User;

    public function update(UpdateDTO $DTO): bool;

    public function getAll(): Collection;
}
