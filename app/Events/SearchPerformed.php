<?php

namespace App\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;

class SearchPerformed implements ShouldDispatchAfterCommit
{
    public function __construct(
        public readonly string $eventId,
        public readonly ?int $userId,
        public readonly string $query,
        public readonly string $occurredAt,
        public readonly ?string $sessionId = null,
    ) {}
}
