<?php

namespace App\Http\Controllers\Api;

use App\Events\OrderFulfillmentRequested;
use App\Http\Controllers\Controller;
use App\Jobs\ExpireInventoryReservation;
use App\Jobs\RefundLateStripePayment;
use App\Models\Order;
use App\Services\StripeGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StripeWebhookController extends Controller
{
    public function store(Request $request, StripeGateway $stripe): JsonResponse
    {
        $event = $stripe->verifyWebhook($request);
        $object = $event['data']['object'] ?? [];
        $type = $event['type'];
        $order = $this->findOrder($object);
        $duplicate = DB::transaction(function () use ($event, $object, $order, $type): bool {
            $inserted = DB::table('processed_webhook_events')->insertOrIgnore([
                'provider' => 'stripe',
                'event_id' => $event['id'],
                'event_type' => $type,
                'processed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($inserted === 0) {
                return true;
            }

            if ($order === null) {
                if ($type === 'checkout.session.completed' && ($object['payment_status'] ?? null) === 'paid') {
                    throw new HttpException(422, 'The completed Stripe Checkout Session does not match an order.');
                }

                return false;
            }

            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
            if ($type === 'checkout.session.completed' && ($object['payment_status'] ?? null) === 'paid') {
                $paymentIntentId = is_string($object['payment_intent'] ?? null) ? $object['payment_intent'] : null;
                $amountIsValid = (int) ($object['amount_total'] ?? -1) === (int) round((float) $lockedOrder->total * 100);
                $currencyIsValid = ($object['currency'] ?? null) === config('services.stripe.currency');
                $transactionMatches = ($object['metadata']['transaction_id'] ?? null) === $lockedOrder->transaction_id;
                $reservationExists = $lockedOrder->inventoryReservations()
                    ->whereNotNull('released_at')
                    ->doesntExist()
                    && $lockedOrder->inventoryReservations()->exists();

                if ($lockedOrder->status === 'pending'
                    && $lockedOrder->reservation_expires_at?->isFuture()
                    && $reservationExists
                    && $lockedOrder->payment_method === 'stripe'
                    && $amountIsValid
                    && $currencyIsValid
                    && $transactionMatches
                    && ($object['id'] ?? null) === $lockedOrder->stripe_checkout_session_id
                    && $paymentIntentId !== null) {
                    $lockedOrder->update([
                        'status' => 'preparing',
                        'payment_status' => 'paid',
                        'stripe_payment_intent_id' => $paymentIntentId,
                    ]);
                    $lockedOrder->inventoryReservations()
                        ->whereNull('released_at')
                        ->update(['committed_at' => now()]);
                    event(new OrderFulfillmentRequested($lockedOrder->id, $lockedOrder->transaction_id));
                } elseif ($paymentIntentId !== null && $lockedOrder->payment_status !== 'paid') {
                    $lockedOrder->update([
                        'payment_status' => 'refund_pending',
                        'stripe_payment_intent_id' => $paymentIntentId,
                    ]);
                    RefundLateStripePayment::dispatch($lockedOrder->id, $paymentIntentId);
                }
            }

            if (in_array($type, ['checkout.session.expired', 'checkout.session.async_payment_failed'], true)
                && $lockedOrder->status === 'pending') {
                $lockedOrder->update(['payment_status' => 'failed']);
                ExpireInventoryReservation::dispatch($lockedOrder->id, true);
            }

            return false;
        });

        return response()->json(['received' => true, 'duplicate' => $duplicate]);
    }

    private function findOrder(array $object): ?Order
    {
        $transactionId = $object['metadata']['transaction_id'] ?? null;
        if (is_string($transactionId)) {
            return Order::query()->where('transaction_id', $transactionId)->first();
        }

        $sessionId = $object['id'] ?? null;
        if (is_string($sessionId)) {
            return Order::query()->where('stripe_checkout_session_id', $sessionId)->first();
        }

        return null;
    }
}
