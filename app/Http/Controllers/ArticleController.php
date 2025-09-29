<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Http\Resources\ArticleResource;
use Exception;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArticleController extends BaseController
{
    public function __construct(
        protected ArticleService $articleService,
        protected ArticleResource $articleResource
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $filterable = $request->query();
            $articles = $this->articleService->index($filterable);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $this->articleResource->collection($articles),
            message: "Article Fetched Successfully",
        );
    }

    public function show(string $articlesId): JsonResponse
    {
        try {
            $article = $this->articleService->fetch($articlesId);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $this->articleResource->make($article),
            message: "Article Fetched Successfully",
        );
    }

    public function store(ArticleRequest $articleRequest): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $articleRequest->validated();
            $article = $this->articleService->store($data);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            payload: $this->articleResource->make($article),
            message: "Article created successfully",
        );
    }

    public function update(ArticleRequest $articleRequest, string $articleId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $articleRequest->validated();
            $this->articleService->update($data, $articleId);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Article updated successfully"
        );
    }

    public function destroy(string $articleId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->articleService->delete($articleId);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Article deleted successfully"
        );
    }
}
