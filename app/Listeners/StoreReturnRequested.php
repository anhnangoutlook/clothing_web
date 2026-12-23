<?php

namespace App\Listeners;

use App\Events\ReturnRequested;
use App\Jobs\RecordBusinessEvent;
use App\Models\User;
use App\Services\ConsentService;

class StoreReturnRequested
{
    public function __construct(private readonly ConsentService $consentService) {}

    public function handle(ReturnRequested $event): void
    {
        $user = User::query()->find($event->userId);
        if ($user === null || ! $this->consentService->allowsUser($user, 'analytics', 'web')) {
            return;
        }

        RecordBusinessEvent::dispatch(
            $event->eventId,
            'ReturnRequested',
            $event->userId,
            ['order_id' => $event->orderId],
            $event->occurredAt,
            $event->sessionId,
        );
    }
}
