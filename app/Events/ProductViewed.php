<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class ProductViewed implements ShouldDispatchAfterCommit
{
    public function __construct(
        public readonly string $eventId,
        public readonly ?int $userId,
        public readonly int $productId,
        public readonly string $occurredAt,
        public readonly ?string $sessionId = null,
    ) {}
}
