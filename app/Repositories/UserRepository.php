<?php

namespace App\Repositories;

use App\Enums\RoleEnum;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(
        protected User $user
    ) {
        $this->model = $user;

        parent::__construct();
    }
}
