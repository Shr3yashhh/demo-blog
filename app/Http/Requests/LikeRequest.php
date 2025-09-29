<?php

namespace App\Http\Requests;

class LikeRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            "is_like" => "required|boolean",
        ];
    }
}
