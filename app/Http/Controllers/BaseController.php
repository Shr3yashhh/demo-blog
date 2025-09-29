<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class BaseController extends Controller
{
    public function __construct()
    {
    }

    public function response(
        ?string $message = null,
        mixed $payload = null,
        string $status = "success",
        mixed $responseCode = Response::HTTP_OK
    ): JsonResponse {
        $response = [
            "status" => $status,
            "message" => json_decode($message) ?? $message,
            "payload" => is_object($payload)
                ? $payload->response()->getData(true)
                : ["data" => $payload],
        ];

        if ($payload === null) {
            unset($response["payload"]);
        }

        return response()->json($response, (int) $responseCode);
    }

    public function successResponse(mixed $payload = [], ?string $message = null, mixed $responseCode = Response::HTTP_OK): JsonResponse
    {
        return $this->response(
            message: $message,
            payload: $payload,
            status: "success",
            responseCode: $responseCode
        );
    }

    public function handleException(object $exception): JsonResponse
    {
        // dd($exception->getCode());
        $defaultResponseCode = $exception->getCode() != "42S22"
            ? $exception->getCode()
            : Response::HTTP_INTERNAL_SERVER_ERROR;

        return $this->errorResponse(
            message: $exception->getMessage(),
            responseCode: $defaultResponseCode
        );
    }

    public function errorResponse(string $message, mixed $responseCode = Response::HTTP_INTERNAL_SERVER_ERROR): JsonResponse
    {
        return $this->response(
            message: $message,
            status: "error",
            responseCode: $responseCode
        );
    }

    public function successResponseWithMessage(string $message, mixed $responseCode = Response::HTTP_OK): JsonResponse
    {
        return $this->response(
            message: $message,
            responseCode: $responseCode
        );
    }
}