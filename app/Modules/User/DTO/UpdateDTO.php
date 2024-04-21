<?php

namespace App\Modules\User\DTO;

class UpdateDTO
{
    public function __construct(
        private int $userId,
        private string $firstName,
        private string $lastName,
    )
    {
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }
}
