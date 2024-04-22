<?php

namespace App\Modules\Auth\Http\Requests;

use App\Http\Requests\DefaultRequest;
use App\Modules\Auth\DTO\LoginDTO;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginUserRequest extends DefaultRequest
{
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'min:6',
                'max:255',
                'email'
            ],
            'password' => [
                'required',
                'min:8'
            ]
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success'   => false,
            'message'   => 'Validation errors',
            'data'      => $validator->errors()
        ]));
    }

    public function getDTO(): LoginDTO
    {
        return new LoginDTO(
            email: $this->validated('email'),
            password: $this->validated('password')
        );
    }
}
