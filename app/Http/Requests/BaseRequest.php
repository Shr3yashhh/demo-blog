<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class BaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [];

        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            $rules = $this->update();
        } elseif ($this->method() == 'POST') {
            $rules = $this->store();
        }

        return $rules;
    }

    protected function store(): array
    {
        return [];
    }

    protected function update(): array
    {
        return $this->store();
    }

    protected function formatErrors(Validator $validator)
    {
        return $validator->getMessageBag()->toArray();
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->response(
            $this->formatErrors($validator)
        ));
    }

    public function response(array $errors)
    {
        return new JsonResponse(['message' => $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
