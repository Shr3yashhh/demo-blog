<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Http\Resources\CommentResource;
use Exception;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends BaseController
{
    public function __construct(
        protected CommentService $commentService,
        protected CommentResource $commentResource,
    ) {
    }

    public function index(Request $request, string $articleId): JsonResponse
    {
        try {
            $filterable = $request->query();
            $comments = $this->commentService->index($filterable, $articleId);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $this->commentResource->collection($comments),
            message: "Comments fetch successfully"
        );
    }

    public function getDepthComment(Request $request, string $articleId, string $commentId): JsonResponse
    {
        try {
            $comments = $this->commentService->getDepthComment($commentId);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $this->commentResource->collection($comments),
            message: "Comments fetch successfully"
        );
    }

    // POST /api/articles/{article}/comments
    public function store(CommentRequest $request, string $articleId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $this->commentService->store($data, $articleId);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Comment Added successfully",
        );

    }

    // DELETE /api/comments/{comment}
    public function destroy(string $commentId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->commentService->delete($commentId);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Comment deleted successfully",
        );
    }
}
