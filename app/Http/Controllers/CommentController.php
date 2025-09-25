<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use Exception;
use App\Services\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommentController extends BaseController
{
    public function __construct(
        protected CommentService $commentService
    ) {
    }

    public function index(Request $request, string $articalId): JsonResponse
    {
        try {
            $filterable = $request->query();
            $comments = $this->commentService->index($filterable, $articalId);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $comments,
            message: "Comments fetch successfully"
        );
    }

    // POST /api/articles/{article}/comments
    public function store(CommentRequest $request, string $articalId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $this->commentService->store($data, $articalId);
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
