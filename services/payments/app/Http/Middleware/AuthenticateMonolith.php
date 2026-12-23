<?php

namespace PaymentService\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMonolith
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedToken = (string) config('services.payment_service_token');
        $providedToken = $request->bearerToken();

        if (strlen($expectedToken) < 32) {
            return response()->json(['message' => 'Payment service authentication is not configured.'], 503);
        }

        if (! is_string($providedToken) || ! hash_equals($expectedToken, $providedToken)) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return $next($request);
    }
}
