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

    // public function index(array $filterable, string $articalId)
    // {
    //     $mode = $filterable["mode"] ?? "tree";

    //     $comments = $this->likeRepository->getCommentByArticalId($articalId, $filterable);

    //     if ($mode === "flat")
    //         return response()->json($comments);

    //     return $this->buildTree($comments);
    // }

    public function storeOrRemove(array $data, string $articalId): void
    {
        $userId = auth()->id ?? 1;

        $storeData = [
            "article_id" => $articalId,
            "user_id" => $userId,
            "is_like" => $data["is_like"],
        ];

        $like = $this->likeRepository->getByArticalIdAndUserId(articalId: $articalId, userId: $userId);

        if ($like && $data["is_like"] === false) {
            $this->likeRepository->update(["is_like" => false], $like->id);
        } else if ($like && $data["is_like"] === true) {
            $this->likeRepository->update(["is_like" => true], $like->id);
        } else if (!$like && $data["is_like"] === true) {
            $this->likeRepository->store($storeData);
        }
    }

    public function delete(string $articalId): void
    {
        $like = $this->likeRepository->getByArticalIdAndUserId(articalId: $articalId, userId: auth()->id);
        if ($like) {
            $this->likeRepository->delete($like->id);
        }
    }

    public function myLike(string $articalId): object
    {
        return $this->likeRepository->getByArticalIdAndUserId(articalId: $articalId, userId: auth()->id);
    }
}
