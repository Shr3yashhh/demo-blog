<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends BaseRequest
{
    public function store(): array
    {
        return [
            "name" => "required|string",
            "email" => [
                "required",
                "email:rfc,filter",
                "unique:users,email",
            ],
            "password" => "required|confirmed|min:6",
        ];
    }

    public function update(): array
    {
        // $userId = $this->route('user');
        $rules = $this->store();

        // we wont update email for now
        unset($rules["email"]);

        return $rules;
    }
}
