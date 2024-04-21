<?php

namespace App\Modules\User\Http\Requests;

use App\Http\Requests\DefaultRequest;
use App\Modules\User\DTO\UpdateDTO;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class UpdateUserRequest extends DefaultRequest
{
    public function rules(): array
    {
        return [
            'first_name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
            'last_name' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],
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

    public function getDTO(): UpdateDTO
    {
        return new UpdateDTO(
            userId: Auth::user()->id,
            firstName: $this->validated('first_name'),
            lastName: $this->validated('last_name'),
        );
    }
}
