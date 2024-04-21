<?php

namespace App\Modules\User\DTO;

use Illuminate\Support\Facades\Hash;

class RegistrationDTO
{
    public function __construct(
        private string $email,
        private string $password,
    )
    {
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return Hash::make($this->password);
    }
}
