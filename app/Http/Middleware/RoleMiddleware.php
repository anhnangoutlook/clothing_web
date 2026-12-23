<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $normalizedRole = strtolower(trim((string) $user->getAttribute('role')));
        $normalizedRoles = array_map(
            fn (string $role): string => strtolower(trim($role)),
            $roles,
        );

        if (! in_array($normalizedRole, $normalizedRoles, true)) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
