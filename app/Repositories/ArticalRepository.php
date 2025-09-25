<?php

namespace App\Repositories;

use App\Models\Artical;
use App\Repositories\Interfaces\ArticalRepositoryInterface;

class ArticalRepository extends BaseRepository implements ArticalRepositoryInterface
{
    public function __construct(
        protected Artical $artical
    ) {
        $this->model = $artical;

        parent::__construct();
    }

    public function fetchAllArticalWithComments(array $filterable = [], array $with = []): object
    {
        $rows = $this->model::with(['comments' => function ($query) {
            $query->whereNull('parent_id');
        }])->orderBy('created_at', 'desc');

        return $this->getFiltered($rows, $filterable);
    }
}
