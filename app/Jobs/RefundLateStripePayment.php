<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\StripeGateway;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class RefundLateStripePayment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public int $timeout = 30;

    public array $backoff = [5, 15, 30, 60];

    public function __construct(public readonly int $orderId, public readonly string $paymentIntentId) {}

    public function handle(StripeGateway $stripe): void
    {
        DB::transaction(function () use ($stripe): void {
            $order = Order::query()->lockForUpdate()->findOrFail($this->orderId);
            if ($order->payment_status === 'refunded') {
                return;
            }
            $stripe->refund($this->paymentIntentId, $order->transaction_id);
            $order->update([
                'payment_status' => 'refunded',
                'stripe_payment_intent_id' => $this->paymentIntentId,
            ]);
        }, attempts: 3);
    }
}
