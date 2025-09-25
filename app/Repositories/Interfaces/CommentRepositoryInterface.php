<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface CommentRepositoryInterface extends BaseRepositoryInterface
{
    public function getCommentByArticalId(string $articalId, array $filterable = []): Collection;
}
