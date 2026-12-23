<?php

namespace App\Listeners;

use App\Events\OrderCompleted;
use App\Jobs\RecordBusinessEvent;
use App\Models\User;
use App\Services\ConsentService;

class StoreOrderCompleted
{
    public function __construct(private readonly ConsentService $consentService) {}

    public function handle(OrderCompleted $event): void
    {
        $user = User::query()->find($event->userId);
        if ($user === null || ! $this->consentService->allowsUser($user, 'analytics', 'web')) {
            return;
        }

        RecordBusinessEvent::dispatch($event->eventId, 'OrderCompleted', $event->userId, [
            'order_id' => $event->orderId,
            'transaction_id' => $event->transactionId,
        ], $event->occurredAt, $event->sessionId);
    }
}
