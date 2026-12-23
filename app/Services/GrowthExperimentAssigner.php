<?php

namespace App\Services;

use App\Models\GrowthAssignment;
use App\Models\GrowthAssignmentOutcome;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class GrowthExperimentAssigner
{
    public function __construct(private readonly ConsentService $consentService) {}

    public function assign(Request $request, string $campaignType, int $campaignId, int $holdoutPercent): ?string
    {
        if ($holdoutPercent === 0) {
            return 'treatment';
        }
        if (! $this->consentService->allows($request, 'analytics', 'web')) {
            return null;
        }

        $preference = $this->consentService->preferenceFor($request, 'analytics', 'web');
        if ($preference !== null) {
            $subjectType = $preference->subject_type;
            $subjectId = $preference->subject_id;
        } elseif ($request->user() instanceof User && $request->user()->analytics_consent) {
            $subjectType = 'account';
            $subjectId = (string) $request->user()->getAuthIdentifier();
        } else {
            $subjectType = 'device';
            $subjectId = hash('sha256', (string) $request->session()->getId());
        }

        $assignment = GrowthAssignment::query()->firstOrCreate(
            [
                'campaign_type' => $campaignType,
                'campaign_id' => $campaignId,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
            ],
            [
                'group_name' => hexdec(substr(hash('sha256', $campaignType.':'.$campaignId.':'.$subjectType.':'.$subjectId), 0, 7)) % 100 < $holdoutPercent
                    ? 'control'
                    : 'treatment',
                'assigned_at' => now(),
            ],
        );

        return $assignment->group_name;
    }

    public function recordOrder(Request $request, Order $order): void
    {
        if (! $this->consentService->allows($request, 'analytics', 'web')) {
            return;
        }

        [$subjectType, $subjectId] = $this->subject($request);
        $assignments = GrowthAssignment::query()
            ->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId)
            ->get();

        foreach ($assignments as $assignment) {
            GrowthAssignmentOutcome::query()->firstOrCreate([
                'growth_assignment_id' => $assignment->getKey(),
                'order_id' => $order->getKey(),
            ]);
        }
    }

    public function completeOrder(Order $order): void
    {
        if ($order->status !== 'completed' || $order->payment_status !== 'paid') {
            return;
        }

        GrowthAssignmentOutcome::query()
            ->where('order_id', $order->getKey())
            ->whereNull('completed_at')
            ->update(['completed_at' => now(), 'updated_at' => now()]);
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function subject(Request $request): array
    {
        $preference = $this->consentService->preferenceFor($request, 'analytics', 'web');
        if ($preference !== null) {
            return [$preference->subject_type, $preference->subject_id];
        }
        if ($request->user() instanceof User && $request->user()->analytics_consent) {
            return ['account', (string) $request->user()->getAuthIdentifier()];
        }

        return ['device', hash('sha256', (string) $request->session()->getId())];
    }
}
