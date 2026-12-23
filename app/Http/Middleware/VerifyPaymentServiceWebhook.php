<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyPaymentServiceWebhook
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = (string) config('services.payment_service.webhook_secret');
        $timestamp = filter_var($request->header('X-Payment-Timestamp'), FILTER_VALIDATE_INT);
        $signature = $request->header('X-Payment-Signature');

        if (strlen($secret) < 32) {
            return response()->json(['message' => 'Payment webhook verification is not configured.'], 503);
        }

        if ($timestamp === false
            || $timestamp === null
            || abs(time() - $timestamp) > 300
            || ! is_string($signature)
            || ! preg_match('/\A[a-f0-9]{64}\z/i', $signature)) {
            return response()->json(['message' => 'Invalid payment webhook signature.'], 401);
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);
        if (! hash_equals($expected, $signature)) {
            return response()->json(['message' => 'Invalid payment webhook signature.'], 401);
        }

        return $next($request);
    }
}
