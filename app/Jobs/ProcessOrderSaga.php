<?php

namespace App\Jobs;

use App\Events\OrderFulfillmentRequested;
use App\Exceptions\InsufficientInventory;
use App\Models\Order;
use App\Services\InventoryReservationService;
use App\Services\StripeGateway;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use Throwable;

class ProcessOrderSaga implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 4;

    public int $timeout = 30;

    public array $backoff = [1, 5, 10, 20];

    public function __construct(public readonly int $orderId) {}

    public function handle(InventoryReservationService $inventory, StripeGateway $stripe): void
    {
        $order = Order::query()->with(['items', 'user'])->findOrFail($this->orderId);
        if ($order->status !== 'pending') {
            return;
        }

        try {
            $inventory->reserve($order);
        } catch (InsufficientInventory $exception) {
            Order::query()->whereKey($order->id)->where('status', 'pending')->update([
                'status' => 'failed',
                'payment_status' => 'failed',
            ]);

            return;
        }

        $order->refresh();
        if ($order->status !== 'pending') {
            return;
        }

        if ($order->payment_status === 'paid') {
            $transactionId = $order->transaction_id ?? (string) Str::uuid();
            $order->update([
                'status' => 'preparing',
                'transaction_id' => $transactionId,
            ]);
            $order->inventoryReservations()->whereNull('released_at')->update(['committed_at' => now()]);
            event(new OrderFulfillmentRequested($order->id, $transactionId));

            return;
        }

        if (in_array($order->payment_method, ['cash', 'cod'], true)) {
            $transactionId = $order->transaction_id ?? (string) Str::uuid();
            $order->update([
                'status' => 'preparing',
                'transaction_id' => $transactionId,
            ]);
            $order->inventoryReservations()->whereNull('released_at')->update(['committed_at' => now()]);
            event(new OrderFulfillmentRequested($order->id, $transactionId));

            return;
        }

        if (config('queue.default') !== 'sync') {
            ExpireInventoryReservation::dispatch($order->id)->delay($order->reservation_expires_at);
        }
        if (in_array($order->payment_method, ['online', 'bank_transfer', 'khqr'], true)) {
            return;
        }

        if ($order->stripe_checkout_session_id !== null) {
            return;
        }

        $session = $stripe->createCheckoutSession($order);
        $order->update([
            'stripe_checkout_session_id' => $session['id'],
            'stripe_checkout_url' => $session['url'],
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        $order = Order::query()->find($this->orderId);
        if ($order === null || $order->payment_status === 'paid') {
            return;
        }

        app(InventoryReservationService::class)->release($order, 'failed');
    }
}
