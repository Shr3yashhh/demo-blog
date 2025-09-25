<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
    ) {
    }

    public function index(): object
    {
        $users = $this->userRepository->fetchAll();

        return $users;
    }

    public function fetch(array $filterable, string $userId): object
    {
        return $this->userRepository->fetch($userId);
    }

    public function store(array $data): void
    {
        $data["password"] = Hash::make($data["password"]);
        $this->userRepository->store($data);
    }

    public function update(string $userId, array $data): void
    {
        $this->userRepository->fetch($userId);

        $this->userRepository->update($data, $userId);
    }

    public function profile(): object
    {
        $userId = auth()->id;
        return $this->userRepository->fetch($userId);
    }
}