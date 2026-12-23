<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireJwtScope
{
    public function handle(Request $request, Closure $next, string $scope): Response
    {
        if (! in_array($scope, $request->attributes->get('jwt_scopes', []), true)) {
            return response()->json(['message' => 'The access token does not grant this scope.'], 403);
        }

        return $next($request);
    }
}
