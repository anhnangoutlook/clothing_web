<?php

namespace App\Http\Controllers\Api;

use App\Events\OrderFulfillmentRequested;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentServiceWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'uuid'],
            'event_type' => ['required', 'in:payment.succeeded'],
            'payment_intent_id' => ['required', 'uuid'],
            'transaction_id' => ['required', 'uuid'],
            'md5' => ['required', 'string', 'regex:/\A[a-f0-9]{32}\z/i'],
            'amount_minor' => ['required', 'integer', 'min:1'],
            'currency' => ['required', 'in:USD,KHR'],
            'occurred_at' => ['required', 'date'],
            'correlation_id' => ['required', 'uuid'],
        ]);

        if (! Str::isUuid($request->header('X-Correlation-ID'))) {
            return response()->json(['message' => 'A valid correlation ID is required.'], 422);
        }

        $order = Order::query()->where('transaction_id', $validated['transaction_id'])->first();
        if ($order === null) {
            return response()->json(['message' => 'Order is not available for payment reconciliation yet.'], 409);
        }

        $fulfillmentRequested = false;
        $disposition = DB::transaction(function () use ($validated, &$fulfillmentRequested): string {
            $lockedOrder = Order::query()
                ->where('transaction_id', $validated['transaction_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $inserted = DB::table('processed_webhook_events')->insertOrIgnore([
                'provider' => 'payment-service',
                'event_id' => $validated['event_id'],
                'event_type' => $validated['event_type'],
                'processed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($inserted === 0 || $lockedOrder->payment_status === 'paid') {
                return 'duplicate';
            }

            $paymentMatches = $lockedOrder->payment_method === 'khqr'
                && is_string($lockedOrder->khqr_md5)
                && hash_equals($lockedOrder->khqr_md5, $validated['md5'])
                && $lockedOrder->payment_currency === $validated['currency']
                && (int) $lockedOrder->payment_amount_minor === (int) $validated['amount_minor'];

            if (! $paymentMatches) {
                Log::warning('Payment service event did not match the stored order payment.', [
                    'event_id' => $validated['event_id'],
                    'order_id' => $lockedOrder->getKey(),
                    'correlation_id' => $validated['correlation_id'],
                ]);

                return 'ignored';
            }

            $reservationIsActive = $lockedOrder->status === 'pending'
                && $lockedOrder->reservation_expires_at?->isFuture()
                && $lockedOrder->inventoryReservations()
                    ->whereNull('released_at')
                    ->whereNull('committed_at')
                    ->exists();

            if (! $reservationIsActive) {
                $lockedOrder->update([
                    'status' => 'failed',
                    'payment_status' => 'refund_pending',
                ]);
                Log::warning('Confirmed KHQR payment needs manual compensation because its order reservation is no longer active.', [
                    'event_id' => $validated['event_id'],
                    'order_id' => $lockedOrder->getKey(),
                    'correlation_id' => $validated['correlation_id'],
                ]);

                return 'compensation_required';
            }

            $lockedOrder->update([
                'payment_status' => 'paid',
                'payment_verified_at' => now(),
                'status' => 'preparing',
                'payment_service_intent_id' => $validated['payment_intent_id'],
            ]);
            $lockedOrder->inventoryReservations()
                ->whereNull('released_at')
                ->whereNull('committed_at')
                ->update(['committed_at' => now()]);
            $fulfillmentRequested = true;

            return 'accepted';
        }, attempts: 3);

        if ($fulfillmentRequested) {
            $order->refresh();
            event(new OrderFulfillmentRequested((int) $order->getKey(), $order->transaction_id));
        }

        return response()->json([
            'accepted' => in_array($disposition, ['accepted', 'duplicate'], true),
            'disposition' => $disposition,
        ]);
    }
}
