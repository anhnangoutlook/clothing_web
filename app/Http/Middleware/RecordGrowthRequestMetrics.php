<?php

namespace App\Http\Middleware;

use App\Services\GrowthMetricsService;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class RecordGrowthRequestMetrics
{
    public function __construct(private readonly GrowthMetricsService $metrics) {}

    public function handle(Request $request, Closure $next): Response
    {
        $startedAt = hrtime(true);
        $routeName = $request->route()?->uri() ?? 'unmatched';

        try {
            $response = $next($request);
        } catch (Throwable $exception) {
            $statusCode = match (true) {
                $exception instanceof ValidationException => 422,
                $exception instanceof AuthenticationException => 401,
                $exception instanceof AuthorizationException => 403,
                $exception instanceof ModelNotFoundException => 404,
                $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
                default => 500,
            };
            $this->metrics->recordRequest($routeName, $statusCode, (int) ((hrtime(true) - $startedAt) / 1_000_000));
            throw $exception;
        }

        $this->metrics->recordRequest(
            $routeName,
            $response->getStatusCode(),
            (int) ((hrtime(true) - $startedAt) / 1_000_000),
        );

        return $response;
    }
}
