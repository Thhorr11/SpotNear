<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Arr;
use InvalidArgumentException;
use RuntimeException;

class JwtService
{
    private const ALGORITHM = 'HS256';

    public function generate(User $user, int $ttlSeconds = 86400): string
    {
        $issuedAt = now()->timestamp;

        return $this->encode([
            'iss' => config('app.url'),
            'sub' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'iat' => $issuedAt,
            'exp' => $issuedAt + $ttlSeconds,
        ]);
    }

    public function decode(string $token): array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            throw new InvalidArgumentException('Token tidak valid');
        }

        [$encodedHeader, $encodedPayload, $signature] = $parts;

        $header = $this->jsonDecode($this->base64UrlDecode($encodedHeader));
        $payload = $this->jsonDecode($this->base64UrlDecode($encodedPayload));
        $expectedSignature = $this->sign($encodedHeader.'.'.$encodedPayload);

        if (($header['alg'] ?? null) !== self::ALGORITHM || ! hash_equals($expectedSignature, $signature)) {
            throw new InvalidArgumentException('Token tidak valid');
        }

        if ((int) Arr::get($payload, 'exp', 0) < now()->timestamp) {
            throw new RuntimeException('Token sudah kedaluwarsa');
        }

        return $payload;
    }

    private function encode(array $payload): string
    {
        $encodedHeader = $this->base64UrlEncode(json_encode([
            'typ' => 'JWT',
            'alg' => self::ALGORITHM,
        ], JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = $this->sign($encodedHeader.'.'.$encodedPayload);

        return $encodedHeader.'.'.$encodedPayload.'.'.$signature;
    }

    private function sign(string $value): string
    {
        return $this->base64UrlEncode(hash_hmac('sha256', $value, $this->secret(), true));
    }

    private function secret(): string
    {
        $key = (string) config('app.key');

        if (str_starts_with($key, 'base64:')) {
            return base64_decode(substr($key, 7), true) ?: $key;
        }

        return $key;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $decoded = base64_decode(strtr($value, '-_', '+/'), true);

        if ($decoded === false) {
            throw new InvalidArgumentException('Token tidak valid');
        }

        return $decoded;
    }

    private function jsonDecode(string $value): array
    {
        $decoded = json_decode($value, true);

        if (! is_array($decoded)) {
            throw new InvalidArgumentException('Token tidak valid');
        }

        return $decoded;
    }
}
