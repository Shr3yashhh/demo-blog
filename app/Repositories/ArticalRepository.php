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
}
