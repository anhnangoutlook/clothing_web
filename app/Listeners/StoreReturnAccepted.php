<?php

namespace App\Listeners;

use App\Events\ReturnAccepted;
use App\Jobs\RecordBusinessEvent;
use App\Models\User;
use App\Services\ConsentService;

class StoreReturnAccepted
{
    public function __construct(private readonly ConsentService $consentService) {}

    public function handle(ReturnAccepted $event): void
    {
        $user = User::query()->find($event->userId);
        if ($user === null || ! $this->consentService->allowsUser($user, 'analytics', 'web')) {
            return;
        }

        RecordBusinessEvent::dispatch($event->eventId, 'ReturnAccepted', $event->userId, [
            'return_request_id' => $event->returnRequestId,
            'order_id' => $event->orderId,
        ], $event->occurredAt);
    }
}
