<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\Request;
use Throwable;

trait ResolvesApiUser
{
    protected function apiUser(Request $request): ?User
    {
        if ($request->user()) {
            return $request->user();
        }

        $token = $request->bearerToken();

        if (! $token) {
            return null;
        }

        try {
            $payload = app(JwtService::class)->decode($token);
        } catch (Throwable) {
            return null;
        }

        return User::query()->find($payload['sub'] ?? null);
    }
}
