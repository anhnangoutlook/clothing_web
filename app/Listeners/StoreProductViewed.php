<?php

namespace App\Listeners;

use App\Events\ProductViewed;
use App\Jobs\RecordBusinessEvent;
use App\Models\User;
use App\Services\ConsentService;

class StoreProductViewed
{
    public function __construct(private readonly ConsentService $consentService) {}

    public function handle(ProductViewed $event): void
    {
        if ($event->userId !== null) {
            $user = User::query()->find($event->userId);
            if ($user === null || ! $this->consentService->allowsUser($user, 'analytics', 'web')) {
                return;
            }
        }

        RecordBusinessEvent::dispatch($event->eventId, 'ProductViewed', $event->userId, [
            'product_id' => $event->productId,
        ], $event->occurredAt, $event->sessionId);
    }
}
