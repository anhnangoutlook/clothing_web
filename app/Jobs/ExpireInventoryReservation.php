<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\InventoryReservationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ExpireInventoryReservation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public int $timeout = 30;

    public array $backoff = [5, 15, 30, 60];

    public function __construct(public readonly int $orderId, public readonly bool $forceRelease = false) {}

    public function handle(InventoryReservationService $inventory): void
    {
        $order = Order::query()->findOrFail($this->orderId);
        if ($order->status !== 'pending' || $order->payment_status === 'paid') {
            return;
        }

        if (! $this->forceRelease && $order->reservation_expires_at?->isFuture()) {
            self::dispatch($order->id)->delay($order->reservation_expires_at);

            return;
        }

        $inventory->release($order, $this->forceRelease ? 'failed' : 'expired');
    }
}
