<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class CartChanged implements ShouldDispatchAfterCommit
{
    public function __construct(
        public readonly string $eventId,
        public readonly ?int $userId,
        public readonly string $action,
        public readonly int $productId,
        public readonly int $quantity,
        public readonly string $occurredAt,
        public readonly ?string $sessionId = null,
    ) {}
}
