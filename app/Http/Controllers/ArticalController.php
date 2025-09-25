<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticalRequest;
use App\Http\Resources\ArticalResource;
use Exception;
use App\Services\ArticalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArticalController extends BaseController
{
    public function __construct(
        protected ArticalService $articalService,
        protected ArticalResource $articalResource
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $filterable = $request->query();
            $articals = $this->articalService->index($filterable);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $this->articalResource->collection($articals),
            message: "Artical Fetched Successfully",
        );
    }

    public function show(Request $request, string $articalsId): JsonResponse
    {
        try {
            $artical = $this->articalService->fetch($articalsId);
        } catch (Exception $exception) {
            return $this->handleException($exception);
        }

        return $this->successResponse(
            payload: $this->articalResource->make($artical),
            message: "Artical Fetched Successfully",
        );
    }

    public function store(ArticalRequest $articalRequest): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $articalRequest->validated();
            $this->articalService->store($data);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Artical created successfully",
        );
    }

    public function update(ArticalRequest $articalRequest, string $articalId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $articalRequest->validated();
            $this->articalService->update($data, $articalId);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Artical updated successfully"
        );
    }

    public function destroy(string $articalId): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->articalService->delete($articalId);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->handleException($exception);
        }

        DB::commit();
        return $this->successResponse(
            message: "Artical deleted successfully"
        );
    }
}
