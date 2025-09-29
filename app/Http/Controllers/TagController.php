<?php

namespace App\Http\Controllers;

use App\Http\Resources\TagResource;
use App\Services\TagService;
use Illuminate\Http\Request;

class TagController extends BaseController
{
    public function __construct(
        protected TagService $tagService,
        protected TagResource  $tagResource,
    ) {
    }

    public function index(Request $request)
    {
        $filterable = $request->query();
        $tags = $this->tagService->index($filterable);

        return $this->successResponse(
            payload: $this->tagResource->collection($tags),
            message: "Tags fetched successfully",
        );
    }
}
