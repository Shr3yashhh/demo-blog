<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Repositories\Interfaces\CommentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{
    public function __construct(
        protected Comment $comment,
    ) {
        $this->model = $comment;
        parent::__construct();
    }

    public function getCommentByArticalId(string $articalId, array $filterable = []): object
    {
        $rows = $this->model::where("article_id", $articalId)
            ->whereNull('parent_id')
            ->orderBy('created_at', 'asc');

            // dd( $this->getFiltered($rows, $filterable));
        return $this->getFiltered($rows, $filterable);
    }

    public function getDepthComment(string $commentId, array $filterable = []): Collection
    {
        $rows = $this->model::where("id", $commentId)
            ->whereNull('parent_id')
            ->with('children')
            ->get();

        return $this->getFiltered($rows, $filterable);
    }
}
