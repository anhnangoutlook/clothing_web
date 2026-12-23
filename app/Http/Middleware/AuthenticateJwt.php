<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateJwt
{
    public function __construct(private JwtTokenService $tokens) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        $payload = $token === null ? null : $this->tokens->verify($token);
        $user = $payload === null ? null : User::query()->find($payload['sub']);

        if ($user === null || $user->status !== 'active') {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->setUserResolver(fn (): User => $user);
        $request->attributes->set('jwt_scopes', $payload['scope']);

        return $next($request);
    }
}
