<?php

namespace App\Services;

use App\Repositories\Interfaces\TagRepositoryInterface;

class TagService
{
    public function __construct(
        protected TagRepositoryInterface $tagRepository,
    ) {
    }

    public function index(array $filterable = []): object
    {
        return $this->tagRepository->fetchAll($filterable);
    }
}
