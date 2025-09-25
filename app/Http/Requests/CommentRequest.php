<?php

namespace App\Http\Requests;

class CommentRequest extends BaseRequest
{
    public function store(): array
    {
        return [
            "body" => ["required", "string", "min:3", "max:5000"],
        ];
    }
}
