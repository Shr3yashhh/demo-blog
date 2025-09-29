<?php

namespace App\Services;

use App\Repositories\Interfaces\LikeRepositoryInterface;
use App\Repositories\LikeRepository;
use Illuminate\Http\Request;

class LikeService
{
    public function __construct(
        protected LikeRepositoryInterface $likeRepository,
    ) {
    }

    // public function index(array $filterable, string $articleId)
    // {
    //     $mode = $filterable["mode"] ?? "tree";

    //     $comments = $this->likeRepository->getCommentByArticleId($articleId, $filterable);

    //     if ($mode === "flat")
    //         return response()->json($comments);

    //     return $this->buildTree($comments);
    // }

    public function storeOrRemove(array $data, string $articleId): void
    {
       $userId = auth()->user()->id;
        $isLike = filter_var($data['is_like'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($isLike === null) {
            $isLike = true;
        }

        $this->likeRepository->updateOrStore(
            ['article_id' => $articleId, 'user_id' => $userId],
            ['is_like' => $isLike]
        );
    }

    public function myLike(string $articleId): object
    {
        return $this->likeRepository->getByArticleIdAndUserId(articleId: $articleId, userId: auth()->id);
    }
}
