<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $role = strtolower(trim((string) $user?->getAttribute('role')));

        if ($role === 'staff') {
            return back()->with('error', 'Only Super Admin can perform this action.');
        }

        if (! \in_array($role, ['super_admin', 'admin'], true)) {
            return redirect()->route($user ? 'home' : 'login');
        }

        return $next($request);
    }
}
