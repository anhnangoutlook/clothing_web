<?php

namespace App\Http\Middleware;

use App\Services\ShoppingCart;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SyncPersistentCart
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && method_exists($user, 'isStorefrontViewOnly') && $user->isStorefrontViewOnly()) {
            return $next($request);
        }

        app(ShoppingCart::class)->syncWithDatabase();

        return $next($request);
    }
}
