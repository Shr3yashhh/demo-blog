<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    protected ?string $superAdmin = null;

    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {
    }

    public function login(array $data)
    {
        $token = Auth::guard('api')->attempt($data);
        if (! $token) {
            throw new \Exception("Invalid credentials", Response::HTTP_UNAUTHORIZED);
        }

        $user = $this->userRepository->getBy("email", $data['email']);

        return $this->formatTokenResponse($token, $user);
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());
    }


    protected function formatTokenResponse(string $token, User $user): array
    {
        $ttlMinutes = config('jwt.ttl');

        return [
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'expires_in'   => $ttlMinutes * 60,
            "user" => $user
        ];
    }
}
