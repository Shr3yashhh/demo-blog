<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface CommentRepositoryInterface extends BaseRepositoryInterface
{
    public function getCommentByArticleId(string $articleId, array $filterable = []): object;
    public function getDepthComment(string $commentId, array $filterable = []): object;
}
