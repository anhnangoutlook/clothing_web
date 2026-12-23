<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\JwtTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthTokenController extends Controller
{
    public function store(Request $request, JwtTokenService $tokens): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $user = User::query()->where('email', $validated['email'])->first();

        if ($user === null || $user->status !== 'active' || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'The supplied credentials are invalid.'], 422);
        }

        return response()->json($this->issueTokenPair($user, $tokens));
    }

    public function refresh(Request $request, JwtTokenService $tokens): JsonResponse
    {
        $validated = $request->validate(['refresh_token' => ['required', 'string', 'size:64', 'regex:/^[a-f0-9]+$/i']]);
        $tokenHash = hash('sha256', $validated['refresh_token']);
        $response = DB::transaction(function () use ($tokenHash, $tokens): array {
            $stored = DB::table('api_refresh_tokens')
                ->where('token_hash', $tokenHash)
                ->whereNull('revoked_at')
                ->lockForUpdate()
                ->first();

            abort_if($stored === null || now()->greaterThanOrEqualTo($stored->expires_at), 401, 'The refresh token is invalid or expired.');
            $user = User::query()->where('status', 'active')->findOrFail($stored->user_id);
            $scopes = json_decode($stored->scopes, true, 512, JSON_THROW_ON_ERROR);
            $nextRefreshToken = bin2hex(random_bytes(32));
            DB::table('api_refresh_tokens')->where('id', $stored->id)->update([
                'revoked_at' => now(),
                'updated_at' => now(),
            ]);

            return $this->storeTokenPair($user, $tokens, $scopes, $nextRefreshToken);
        });

        return response()->json($response);
    }

    public function revoke(Request $request): JsonResponse
    {
        $validated = $request->validate(['refresh_token' => ['required', 'string', 'size:64', 'regex:/^[a-f0-9]+$/i']]);
        DB::table('api_refresh_tokens')
            ->where('token_hash', hash('sha256', $validated['refresh_token']))
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now(), 'updated_at' => now()]);

        return response()->json(['revoked' => true]);
    }

    private function issueTokenPair(User $user, JwtTokenService $tokens): array
    {
        return $this->storeTokenPair(
            $user,
            $tokens,
            ['catalog:read', 'cart:write', 'wishlist:write', 'c2b:write', 'orders:write'],
            bin2hex(random_bytes(32)),
        );
    }

    private function storeTokenPair(User $user, JwtTokenService $tokens, array $scopes, string $refreshToken): array
    {
        DB::table('api_refresh_tokens')->insert([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $refreshToken),
            'scopes' => json_encode($scopes, JSON_THROW_ON_ERROR),
            'expires_at' => now()->addDays(config('jwt.refresh_lifetime_days')),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            ...$tokens->issue($user, $scopes, config('jwt.lifetime_seconds')),
            'refresh_token' => $refreshToken,
            'refresh_expires_in' => config('jwt.refresh_lifetime_days') * 86400,
        ];
    }
}
