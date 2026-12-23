<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class OrderFulfillmentRequested implements ShouldDispatchAfterCommit
{
    public function __construct(
        public readonly int $orderId,
        public readonly string $transactionId,
    ) {}
}
