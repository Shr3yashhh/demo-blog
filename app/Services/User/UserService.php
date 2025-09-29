<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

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

    public function fetch(string $userId): object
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
        if (array_key_exists("password", $data) && ($data["password"] === "" || $data["password"] === null)) {
            unset($data["password"]);
        }

        if (array_key_exists("password", $data)) {
            $user = $this->userRepository->fetch($userId);

            if (Hash::check($data["password"], $user->password)) {
                throw new Exception("New password cannot be the same as your current password.", Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            $data["password"] = Hash::make($data["password"]);
        }

        $this->userRepository->update($data, $userId);
    }

    public function profile(): object
    {
        $user = $this->userRepository->fetch(auth()->user()->id);

        return $user;
    }
}