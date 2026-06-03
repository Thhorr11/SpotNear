<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponse;
use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class JwtAuthMiddleware
{
    public function __construct(private readonly JwtService $jwtService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return ApiResponse::error('Token tidak ditemukan', null, 401);
        }

        try {
            $payload = $this->jwtService->decode($token);
        } catch (Throwable $exception) {
            return ApiResponse::error($exception->getMessage(), null, 401);
        }

        $user = User::query()->find($payload['sub'] ?? null);

        if (! $user) {
            return ApiResponse::error('User tidak ditemukan', null, 401);
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
