<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\BaseController;
use App\Http\Requests\UserRequest;
use App\Services\User\UserService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends BaseController
{
    public function __construct(
        protected UserService $userService
    ) {
    }

    // public function index()
    // {
    //     try {
    //         $users = $this->userService->index();
    //     } catch (Exception $exception) {
    //         $this->handleException($exception);
    //     }

    //     return $this->successResponse($users);
    // }

    public function fetch(Request $request, string $userId): JsonResponse
    {
        try {
            $filterable = $request->query();
            $user = $this->userService->fetch($filterable, $userId);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $user
        );
    }

    public function store(UserRequest $userRequest): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $userRequest->validated();
            $this->userService->store($data);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "User created successfully"
        );
    }

    public function update(UserRequest $userRequest, $userId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $userRequest->validated();
            $this->userService->update($userId, $data);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            message: "User updated successfully",
        );
    }

    public function profile(UserRequest $userRequest): JsonResponse
    {
        try {
            $data = $userRequest->validated();
            $user = $this->userService->profile($data);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $user,
            message: "User profile updated successfully",
        );
    }
}
