<?php

namespace App\Modules\Auth\DTO;

class LoginDTO
{
    public function __construct(
        private string $email,
        private string $password
    )
    {
    }

    public function getParams(): array
    {
        return [
            'email' => $this->email,
            'password' => $this->password
        ];
    }
}
