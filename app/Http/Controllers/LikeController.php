<?php

namespace App\Http\Controllers;

use App\Http\Requests\LikeRequest;
use App\Models\Like;
use Illuminate\Http\Request;
use App\Services\LikeService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class LikeController extends BaseController
{
    public function __construct(
        protected LikeService $likeService
    ) {
    }

    // public function index(Request $request, string $articleId): JsonResponse
    // {
    //     try {
    //         $filterable = $request->query();
    //         $likes = $this->likeService->index($filterable, $articleId);
    //     } catch (Exception $exception) {
    //         return $this->handleException($exception);
    //     }

    //     return $this->successResponse(
    //         payload: $likes,
    //         message: "likes fetch successfully"
    //     );
    // }

    public function storeOrRemove(LikeRequest $request, string $articleId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $this->likeService->storeOrRemove($data, $articleId);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Like Added successfully",
        );

    }

    public function destroy(string $likeId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->likeService->delete($likeId);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Like deleted successfully",
        );
    }

    public function myLike(Request $request): JsonResponse
    {
        try {
            $myLike = $this->likeService->myLike($request);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $myLike,
            message: "My like"
        );
    }
}
