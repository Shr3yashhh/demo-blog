<?php

namespace App\Services\Auth;


use App\Enums\StatusEnum;
use App\Enums\SupplierStatusEnum;
use App\Enums\UserStatusEnum;
use App\Exceptions\AdminCheckException;
use App\Exceptions\SupplierCheckException;
use App\Exceptions\UserBlockCheckException;
use App\Exceptions\UserInReviewException;
use Exception;
use App\Enums\RoleEnum;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthService
{
    protected ?string $superAdmin = null;

    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {
    }

    public function login(array $data)
    {
        if (! $token = Auth::guard('api')->attempt($data)) {
            return response()->json(['message' => 'Invalid credentials'], Response::HTTP_UNAUTHORIZED);
        }

        return $this->formatTokenResponse($token);
    }

    public function refresh()
    {
        $token = Auth::guard('api')->refresh();
        return response()->json($this->formatTokenResponse($token));
    }

    public function logout()
    {
        Auth::guard('api')->logout();
        // $user->token()->revoke();
    }

    protected function formatTokenResponse(string $token): array
    {
        $ttlMinutes = config('jwt.ttl');

        return [
            'access_token' => $token,
            'token_type'   => 'Bearer',
            'expires_in'   => $ttlMinutes * 60,
        ];
    }
}
