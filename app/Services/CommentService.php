<?php

namespace App\Services;

use App\Facades\CheckAuthorization;
use App\Repositories\Interfaces\CommentRepositoryInterface;

class CommentService
{
    public function __construct(
        protected CommentRepositoryInterface $commentRepository,
    ) {
    }

    public function index(array $filterable, string $articleId)
    {
        // $mode = $filterable["mode"] ?? "tree";

        return $this->commentRepository->getCommentByArticleId($articleId, $filterable);

        // if ($mode === "flat")
        //     return response()->json($comments);

        // return $this->buildTree($comments);
    }

    public function store(array $data, string $articleId): void
    {
        $parentId = request()->input('parent_id') ?? null;
        $depth = 0;

        $parentComment = $this->commentRepository->getBy("parent_id", $parentId);
        if ($parentComment)
            $depth  = min(10, $parentComment->depth + 1);

        $storeData = [
            'article_id' => $articleId,
            'user_id'    => auth()->id ?? 1,
            'parent_id'  => $parentId,
            'body'       => $data["body"],
            'depth'      => $depth,
        ];

        $comment = $this->commentRepository->store($storeData);
    }

    public function delete(string $commentId): void
    {
        $comment = CheckAuthorization::handle($commentId, "comment", auth()?->user()?->id);

        $this->commentRepository->delete($commentId);
    }

    public function getDepthComment(string $commentId)
    {
        return $this->commentRepository->getDepthComment($commentId, [
            "sort_by" => "created_at",
            "sort_order" => "asc",
        ]);
    }
}
