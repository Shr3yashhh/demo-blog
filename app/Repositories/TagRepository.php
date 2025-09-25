<?php

namespace App\Repositories;

use App\Models\Tag;
use App\Repositories\Interfaces\TagRepositoryInterface;

class TagRepository extends BaseRepository implements TagRepositoryInterface
{
    public function __construct(
        protected Tag $tag
    ){
        $this->model = $tag;

        parent::__construct();
    }
}
