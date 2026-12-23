<?php

namespace App\Jobs;

use App\Models\UserEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class RecordBusinessEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [1, 5, 15, 30];

    public function __construct(
        public readonly string $eventId,
        public readonly string $eventName,
        public readonly ?int $userId,
        public readonly array $payload,
        public readonly string $occurredAt,
        public readonly ?string $sessionId = null,
    ) {}

    public function handle(): void
    {
        DB::table('analytics_events')->insertOrIgnore([
            'event_id' => $this->eventId,
            'event_name' => $this->eventName,
            'user_id' => $this->userId,
            'payload' => json_encode($this->payload, JSON_THROW_ON_ERROR),
            'occurred_at' => $this->occurredAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        UserEvent::query()->firstOrCreate(
            ['event_id' => $this->eventId],
            [
                'user_id' => $this->userId,
                'session_id' => $this->sessionId,
                'event_name' => $this->eventName,
                'payload' => $this->payload,
                'created_at' => $this->occurredAt,
            ],
        );
    }
}
