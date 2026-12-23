<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class ReturnAccepted implements ShouldDispatchAfterCommit
{
    public function __construct(
        public readonly string $eventId,
        public readonly int $userId,
        public readonly int $returnRequestId,
        public readonly int $orderId,
        public readonly string $occurredAt,
    ) {}
}
