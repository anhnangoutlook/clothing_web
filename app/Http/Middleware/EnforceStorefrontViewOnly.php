<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceStorefrontViewOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! method_exists($user, 'isStorefrontViewOnly') || ! $user->isStorefrontViewOnly()) {
            return $next($request);
        }

        $message = 'This storefront is View Only for '.$user->storefrontViewOnlyRole().' accounts.';

        if ($request->is('api/*') || $request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], 403);
        }

        return back()->with('error', $message);
    }
}
