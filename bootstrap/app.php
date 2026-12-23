<?php

use App\Http\Middleware\AuthenticateJwt;
use App\Http\Middleware\EnforceStorefrontViewOnly;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Middleware\RequireJwtScope;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\SyncPersistentCart;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', SyncPersistentCart::class);
        $middleware->appendToGroup('web', SetLocale::class);
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'admin.sensitive' => EnsureSuperAdmin::class,
            'jwt.auth' => AuthenticateJwt::class,
            'jwt.scope' => RequireJwtScope::class,
            'storefront.view-only' => EnforceStorefrontViewOnly::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
