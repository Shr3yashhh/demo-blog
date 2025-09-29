<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\AuthRequest;
use App\Services\Auth\AuthService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends BaseController
{
    public function __construct(
        protected AuthService $authService,
    ) {
    }

    public function login(AuthRequest $authRequest): JsonResponse
    {
        try {
            $data = $authRequest->validated();
            $token = $this->authService->login($data);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $token,
        );
    }

    public function logout(): JsonResponse
    {
        try {
            $this->authService->logout();
        } catch(Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            message: "Logout successful"
        );
    }
}
