<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DispatchOrderFulfillment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [1, 5, 15, 30];

    public function __construct(
        public readonly int $orderId,
        public readonly string $transactionId,
    ) {}

    public function handle(): void
    {
        $order = Order::query()->with('items')->findOrFail($this->orderId);
        if ($order->status !== 'preparing' || $order->transaction_id !== $this->transactionId) {
            return;
        }

        DB::table('fulfillment_events')->insertOrIgnore([
            'event_id' => (string) Str::uuid(),
            'order_id' => $order->id,
            'payload' => json_encode([
                'transaction_id' => $order->transaction_id,
                'items' => $order->items->map(fn ($item): array => [
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                ])->all(),
            ], JSON_THROW_ON_ERROR),
            'dispatched_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
