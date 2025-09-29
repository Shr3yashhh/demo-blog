<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class UserMiddleware
{
    public function handle($request, Closure $next, $guard = null)
    {
        try {
            if ($request->bearerToken()) {
                $user = JWTAuth::parseToken()->authenticate();
                if ($user && $guard) {
                    Auth::shouldUse($guard);
                }
            }
        } catch (TokenExpiredException|TokenInvalidException|JWTException $e) {
        }

        return $next($request);
    }
}
