<?php

namespace App\Services;

use App\Exceptions\DeleteCommentException;
use App\Repositories\Interfaces\CommentRepositoryInterface;
use Exception;
use Symfony\Component\HttpFoundation\Response;

class CommentService
{
    public function __construct(
        protected CommentRepositoryInterface $commentRepository,
    ) {
    }

    public function index(array $filterable, string $articalId)
    {
        // $mode = $filterable["mode"] ?? "tree";

        return $this->commentRepository->getCommentByArticalId($articalId, $filterable);

        // if ($mode === "flat")
        //     return response()->json($comments);

        // return $this->buildTree($comments);
    }

    public function store(array $data, string $articalId): void
    {
        $parentId = request()->input('parent_id') ?? null;
        $depth = 0;

        $parentComment = $this->commentRepository->getBy("article_id", $parentId);
        if ($parentComment)
            $depth  = min(10, $parentComment->depth + 1);

        $storeData = [
            'article_id' => $articalId,
            'user_id'    => auth()->id ?? 1,
            'parent_id'  => $parentId,
            'body'       => $data["body"],
            'depth'      => $depth,
        ];

        $comment = $this->commentRepository->store($storeData);
    }

    public function delete(string $commentId): void
    {
        $comment = $this->commentRepository->fetch($commentId);

        if (auth()->id == $comment->user_id) {
            throw new DeleteCommentException();
        }

        $this->commentRepository->delete($commentId);
    }

    private function buildTree($all): array
    {
        $commentByParent = $all->groupBy("parent_id");
        $makeCommentTree = function ($commentParentId) use (&$makeCommentTree, $commentByParent) {
            return ($commentByParent[$commentParentId] ?? collect())->map(function ($comment) use ($makeCommentTree) {
                $node = $comment->toArray();
                $node["children"] = $makeCommentTree($comment->id);

                return $node;
            })->values()->all();
        };

        return $makeCommentTree(null);
    }

    public function getDepthComment(string $commentId)
    {
        return $this->commentRepository->getDepthComments($commentId);
    }
}
