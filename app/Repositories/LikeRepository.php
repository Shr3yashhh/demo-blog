<?php

namespace App\Repositories;

use App\Models\Like;
use App\Repositories\Interfaces\LikeRepositoryInterface;

class LikeRepository extends BaseRepository implements LikeRepositoryInterface
{
    public function __construct(
        protected Like $like,
    ) {
        $this->model = $like;
        parent::__construct();
    }

    public function getByArticleIdAndUserId(string $articleId, string $userId): ?object
    {
        return $this->model::where("article_id", $articleId)
            ->where("user_id", $userId)
            ->first();
    }
}
