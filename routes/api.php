<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\ConsentPreferencesController;
use App\Http\Controllers\Api\CustomClothingRequestController;
use App\Http\Controllers\Api\PaymentServiceWebhookController;
use App\Http\Controllers\Api\ProductSearchController;
use App\Http\Controllers\Api\ReturnRequestController;
use App\Http\Controllers\Api\StripeWebhookController;
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\TailoringBidController;
use App\Http\Middleware\VerifyPaymentServiceWebhook;
use Illuminate\Support\Facades\Route;

Route::post('/auth/token', [AuthTokenController::class, 'store'])->middleware('throttle:mobile-auth');
Route::post('/auth/refresh', [AuthTokenController::class, 'refresh'])->middleware('throttle:mobile-auth');
Route::post('/auth/revoke', [AuthTokenController::class, 'revoke'])->middleware('throttle:mobile-auth');
Route::get('/catalog/products', [CatalogController::class, 'index']);
Route::get('/search-products', ProductSearchController::class)->name('search-products');
Route::post('/webhooks/stripe', [StripeWebhookController::class, 'store'])->middleware('throttle:webhook');
Route::post('/internal/payments/events', PaymentServiceWebhookController::class)
    ->middleware(VerifyPaymentServiceWebhook::class);

Route::middleware('jwt.auth')->group(function (): void {
    Route::put('/privacy/preferences', [ConsentPreferencesController::class, 'update'])->middleware('throttle:30,1');
    Route::post('/sync', [SyncController::class, 'store'])->middleware(['storefront.view-only', 'jwt.scope:cart:write']);
    Route::post('/custom-requests', [CustomClothingRequestController::class, 'store'])->middleware(['storefront.view-only', 'jwt.scope:c2b:write']);
    Route::post('/custom-requests/{customClothingRequest}/bids', [TailoringBidController::class, 'store'])->middleware(['storefront.view-only', 'jwt.scope:c2b:write']);
    Route::post('/orders/{order}/returns', [ReturnRequestController::class, 'store'])->middleware(['storefront.view-only', 'jwt.scope:orders:write']);
});
