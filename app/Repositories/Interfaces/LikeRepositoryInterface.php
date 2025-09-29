<?php

namespace App\Repositories\Interfaces;

interface LikeRepositoryInterface extends BaseRepositoryInterface
{
    public function getByArticleIdAndUserId(string $articleId, string $userId): ?object;
}
