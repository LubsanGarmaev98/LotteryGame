<?php

namespace App\Modules\User\Http\Requests;

use App\Modules\User\DTO\RegistrationDTO;
use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return false;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'email',
                'min:6',
                'max:255',
                'unique:users'
            ],
            'password' => [
                'required',
                'string',
                'min:4',
                'max:20'
            ]
        ];
    }

    public function getDTO(): RegistrationDTO
    {
        return new RegistrationDTO(
            email: $this->validated('email'),
            password: $this->validated('password')
        );
    }
}
