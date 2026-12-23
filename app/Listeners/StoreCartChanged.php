<?php

namespace App\Listeners;

use App\Events\CartChanged;
use App\Jobs\RecordBusinessEvent;
use App\Models\User;
use App\Services\ConsentService;

class StoreCartChanged
{
    public function __construct(private readonly ConsentService $consentService) {}

    public function handle(CartChanged $event): void
    {
        if ($event->userId !== null) {
            $user = User::query()->find($event->userId);
            if ($user === null || ! $this->consentService->allowsUser($user, 'analytics', 'web')) {
                return;
            }
        }

        RecordBusinessEvent::dispatch($event->eventId, 'CartChanged', $event->userId, [
            'action' => $event->action,
            'product_id' => $event->productId,
            'quantity' => $event->quantity,
        ], $event->occurredAt, $event->sessionId);
    }
}
