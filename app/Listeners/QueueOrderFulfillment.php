<?php

namespace App\Listeners;

use App\Events\OrderFulfillmentRequested;
use App\Jobs\DispatchOrderFulfillment;

class QueueOrderFulfillment
{
    public function handle(OrderFulfillmentRequested $event): void
    {
        DispatchOrderFulfillment::dispatch($event->orderId, $event->transactionId);
    }
}
