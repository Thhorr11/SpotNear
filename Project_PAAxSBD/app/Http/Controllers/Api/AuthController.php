<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly JwtService $jwtService,
    )
    {
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',
        ]);

        return ApiResponse::success([
            'user' => new UserResource($user),
            'token' => $this->jwtService->generate($user),
            'token_type' => 'Bearer',
            'expires_in' => 86400,
        ], 'Register berhasil', 201);
    }

    public function login(LoginRequest $request)
    {
        $auth = $this->authService->login($request->validated());

        if (! $auth) {
            return ApiResponse::error('Email atau password salah', null, 401);
        }

        return ApiResponse::success([
            'user' => new UserResource($auth['user']),
            'token' => $auth['token'],
            'token_type' => $auth['token_type'],
            'expires_in' => $auth['expires_in'],
        ], 'Login berhasil');
    }

    public function me(Request $request)
    {
        return ApiResponse::success(new UserResource($request->user()), 'Data user berhasil diambil');
    }

    public function logout()
    {
        return ApiResponse::success(null, 'Logout berhasil');
    }
}
