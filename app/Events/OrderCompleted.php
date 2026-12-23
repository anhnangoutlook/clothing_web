<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class OrderCompleted implements ShouldDispatchAfterCommit
{
    public function __construct(
        public readonly string $eventId,
        public readonly int $userId,
        public readonly int $orderId,
        public readonly string $transactionId,
        public readonly string $occurredAt,
        public readonly ?string $sessionId = null,
    ) {}
}
