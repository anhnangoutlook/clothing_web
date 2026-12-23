<?php

namespace App\Services;

use App\Models\User;
use JsonException;

class JwtTokenService
{
    public function issue(User $user, array $scopes, int $lifetimeSeconds = 900): array
    {
        $issuedAt = now()->timestamp;
        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->getKey(),
            'iat' => $issuedAt,
            'exp' => $issuedAt + $lifetimeSeconds,
            'jti' => bin2hex(random_bytes(16)),
            'scope' => array_values(array_unique($scopes)),
        ];
        $header = $this->encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $body = $this->encode($payload);
        $signature = $this->base64UrlEncode(hash_hmac('sha256', $header.'.'.$body, $this->secret(), true));

        return [
            'access_token' => $header.'.'.$body.'.'.$signature,
            'token_type' => 'Bearer',
            'expires_in' => $lifetimeSeconds,
            'scope' => $payload['scope'],
        ];
    }

    public function verify(string $token): ?array
    {
        $segments = explode('.', $token);
        if (count($segments) !== 3) {
            return null;
        }

        [$encodedHeader, $encodedPayload, $providedSignature] = $segments;
        $expectedSignature = $this->base64UrlEncode(
            hash_hmac('sha256', $encodedHeader.'.'.$encodedPayload, $this->secret(), true),
        );
        if (! hash_equals($expectedSignature, $providedSignature)) {
            return null;
        }

        try {
            $header = json_decode($this->base64UrlDecode($encodedHeader), true, 512, JSON_THROW_ON_ERROR);
            $payload = json_decode($this->base64UrlDecode($encodedPayload), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }

        if (! is_array($header)
            || ! is_array($payload)
            || ($header['alg'] ?? null) !== 'HS256'
            || ($payload['iss'] ?? null) !== config('app.url')
            || ! is_int($payload['sub'] ?? null)
            || ! is_int($payload['exp'] ?? null)
            || $payload['exp'] <= now()->timestamp
            || ! is_array($payload['scope'] ?? null)) {
            return null;
        }

        return $payload;
    }

    private function encode(array $value): string
    {
        return $this->base64UrlEncode(json_encode($value, JSON_THROW_ON_ERROR));
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $decoded = base64_decode(strtr($value, '-_', '+/'), true);
        if ($decoded === false) {
            throw new JsonException('Invalid token encoding.');
        }

        return $decoded;
    }

    private function secret(): string
    {
        $key = (string) config('jwt.secret');
        if ($key === '') {
            throw new \RuntimeException('JWT_SECRET or APP_KEY must be configured.');
        }

        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded === false) {
                throw new \RuntimeException('The configured JWT signing key is invalid.');
            }

            return $decoded;
        }

        return $key;
    }
}
