<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use PaymentService\Http\Controllers\PaymentIntentController;
use PaymentService\Http\Middleware\AuthenticateMonolith;

Route::get('/health/ready', function () {
    DB::select('SELECT 1');

    return response()->json(['status' => 'ready']);
});

Route::middleware([AuthenticateMonolith::class, 'throttle:60,1'])->prefix('v1')->group(function (): void {
    Route::post('/khqr/intents', [PaymentIntentController::class, 'store']);
    Route::post('/khqr/intents/{idempotencyKey}/verify', [PaymentIntentController::class, 'verify'])
        ->whereUuid('idempotencyKey');
});
