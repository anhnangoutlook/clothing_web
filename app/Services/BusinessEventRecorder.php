<?php

namespace App\Services;

use App\Models\BusinessEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BusinessEventRecorder
{
    private const EVENT_NAMES = [
        'ContentViewed',
        'ContentSaved',
        'CreatorFollowed',
        'StoreVisited',
        'OfferRedeemed',
        'ReferralLinkVisited',
        'OrderCompleted',
        'ReturnRequested',
        'ReturnAccepted',
        'SearchPerformed',
        'CartChanged',
    ];

    private const SOURCES = ['web', 'mobile', 'admin', 'api', 'system'];

    public function __construct(private readonly ConsentService $consentService) {}

    /**
     * @param  array<string, scalar|null>  $properties
     */
    public function record(
        Request $request,
        string $eventName,
        ?string $objectType,
        int|string|null $objectId,
        string $source,
        array $properties = [],
        string $purpose = 'analytics',
    ): void {
        if (! in_array($eventName, self::EVENT_NAMES, true)) {
            throw new \InvalidArgumentException('Unsupported semantic event name.');
        }
        if (! in_array($source, self::SOURCES, true)) {
            throw new \InvalidArgumentException('Unsupported semantic event source.');
        }

        $preference = $this->consentService->preferenceFor($request, $purpose, $source === 'mobile' ? 'mobile' : 'web');
        if (! $this->consentService->allows($request, $purpose, $source === 'mobile' ? 'mobile' : 'web')) {
            $metricDate = now()->toDateString();
            $now = now();
            DB::table('business_event_aggregates')->insertOrIgnore([
                'metric_date' => $metricDate,
                'event_name' => $eventName,
                'source' => $source,
                'event_count' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('business_event_aggregates')
                ->where('metric_date', $metricDate)
                ->where('event_name', $eventName)
                ->where('source', $source)
                ->update(['event_count' => DB::raw('event_count + 1'), 'updated_at' => $now]);

            return;
        }

        [$actorType, $actorId] = $this->actor($request, $preference, $purpose, $source === 'mobile' ? 'mobile' : 'web');
        $correlationId = $request->header('X-Correlation-ID');
        if (! is_string($correlationId) || ! Str::isUuid($correlationId)) {
            $correlationId = (string) Str::uuid();
        }

        BusinessEvent::query()->create([
            'event_id' => (string) Str::uuid(),
            'event_name' => $eventName,
            'schema_version' => 1,
            'actor_type' => $actorType,
            'actor_id' => $actorId,
            'object_type' => $objectType,
            'object_id' => $objectId === null ? null : (string) $objectId,
            'source' => $source,
            'consent_purpose' => $purpose,
            'consent_channel' => $source === 'mobile' ? 'mobile' : 'web',
            'consent_granted' => true,
            'consent_preference_id' => $preference?->getKey(),
            'correlation_id' => $correlationId,
            'properties' => $properties,
            'occurred_at' => now(),
        ]);
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function actor(Request $request, mixed $preference, string $purpose, string $channel): array
    {
        if ($preference?->subject_type === 'account') {
            return ['account', (string) $preference->subject_id];
        }
        if ($preference?->subject_type === 'device') {
            return ['device', (string) $preference->subject_id];
        }
        if ($purpose === 'analytics'
            && $channel === 'web'
            && $request->user() instanceof User
            && $request->user()->analytics_consent) {
            return ['account', (string) $request->user()->getAuthIdentifier()];
        }

        $deviceSubjectId = $this->consentService->deviceSubjectId($request);

        return ['device', $deviceSubjectId ?? hash('sha256', (string) $request->session()->getId())];
    }
}
