<?php

namespace App\Http\Requests;

class ArticalRequest extends BaseRequest
{
    public function store(): array
    {
        return [
            "title" => "string|required|max:255",
            "slug" => "string|required|max:255|unique:articals,slug",
            "body" => "string|required|max:30000",
            "cover_image" => [
                "nullable",
                "sometimes",
                "image",
                "mimes:jpeg,jpg,png,gif,webp",
                "max:10240",
            ],
            "tags" => ["nullable","sometimes","array","max:50"],
            "tags.*" => ["required","string","max:50"],
            "remove_cover_image" => "nullable|bool",
        ];
    }

    public function update(): array
    {
        $articleId = optional($this->route('article'))->id
            ?? $this->route('id')
            ?? $this->input('id');

        $rules = $this->store();

        $rules["slug"] = "sometimes|required|string|max:255|unique:articals,slug,{$articleId}";
        $rules["remove_cover_image"] = "nullable|sometimes|bool";

        return $rules;
    }
}
