<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(private readonly JwtService $jwtService)
    {
    }

    public function login(array $credentials): ?array
    {
        $user = User::query()
            ->where('email', $credentials['email'])
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return null;
        }

        return [
            'user' => $user,
            'token' => $this->jwtService->generate($user),
            'token_type' => 'Bearer',
            'expires_in' => 86400,
        ];
    }
}
