<?php

namespace App\Repositories\Interfaces;

interface LikeRepositoryInterface extends BaseRepositoryInterface
{
    public function getByArticalIdAndUserId(string $articalId, string $userId): object;
}
