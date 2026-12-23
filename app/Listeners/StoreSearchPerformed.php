<?php

namespace App\Listeners;

use App\Events\SearchPerformed;
use App\Jobs\RecordBusinessEvent;
use App\Models\User;
use App\Services\ConsentService;

class StoreSearchPerformed
{
    public function __construct(private readonly ConsentService $consentService) {}

    public function handle(SearchPerformed $event): void
    {
        if ($event->userId !== null) {
            $user = User::query()->find($event->userId);
            if ($user === null || ! $this->consentService->allowsUser($user, 'analytics', 'web')) {
                return;
            }
        }

        RecordBusinessEvent::dispatch($event->eventId, 'SearchPerformed', $event->userId, [
            'query' => $event->query,
        ], $event->occurredAt, $event->sessionId);
    }
}
