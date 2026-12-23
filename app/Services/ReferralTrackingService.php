<?php

namespace App\Services;

use App\Models\CreatorCampaign;
use App\Models\Order;
use App\Models\ReferralAttribution;
use App\Models\ReferralCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReferralTrackingService
{
    public function __construct(
        private readonly ConsentService $consentService,
        private readonly GrowthExperimentAssigner $experimentAssigner,
        private readonly BusinessEventRecorder $events,
    ) {}

    public function capture(Request $request, ReferralCode $referralCode): bool
    {
        $referralCode->loadMissing('campaign.creatorProfile');
        $campaign = $referralCode->campaign;
        if (! $referralCode->is_active
            || ! $this->campaignIsAvailable($campaign)
            || $campaign->creatorProfile?->status !== 'approved') {
            return false;
        }
        $allowed = $this->consentService->allows($request, 'analytics', 'web');
        if (! $allowed) {
            $this->events->record(
                $request,
                'ReferralLinkVisited',
                'creator_campaign',
                $campaign->getKey(),
                'web',
                ['group' => 'contextual'],
            );

            return false;
        }

        $group = $this->experimentAssigner->assign(
            $request,
            'creator_campaign',
            (int) $campaign->getKey(),
            (int) $campaign->holdout_percent,
        );
        if ($group === 'control') {
            $this->events->record(
                $request,
                'ReferralLinkVisited',
                'creator_campaign',
                $campaign->getKey(),
                'web',
                ['group' => 'control'],
            );

            return false;
        }

        $attributedAt = now();
        $expiresAt = $attributedAt->copy()->addDays((int) $campaign->attribution_window_days);
        $request->session()->put('growth_referral_last_touch', [
            'referral_code_id' => $referralCode->getKey(),
            'attributed_at' => $attributedAt->toIso8601String(),
            'expires_at' => $expiresAt->toIso8601String(),
        ]);
        $this->events->record(
            $request,
            'ReferralLinkVisited',
            'creator_campaign',
            $campaign->getKey(),
            'web',
            ['group' => $group],
        );

        return true;
    }

    public function attributeOrder(Request $request, Order $order): void
    {
        $lastTouch = $request->session()->get('growth_referral_last_touch');
        if (! is_array($lastTouch)
            || ! isset($lastTouch['referral_code_id'], $lastTouch['attributed_at'], $lastTouch['expires_at'])
            || ! $this->consentService->allows($request, 'analytics', 'web')) {
            return;
        }

        $attributedAt = Carbon::parse($lastTouch['attributed_at']);
        $expiresAt = Carbon::parse($lastTouch['expires_at']);
        if ($expiresAt->isPast()) {
            $request->session()->forget('growth_referral_last_touch');

            return;
        }

        $referralCode = ReferralCode::query()
            ->with('campaign.creatorProfile')
            ->whereKey($lastTouch['referral_code_id'])
            ->where('is_active', true)
            ->first();
        $campaign = $referralCode?->campaign;
        if ($campaign === null
            || $campaign->status !== 'published'
            || $campaign->creatorProfile?->status !== 'approved') {
            return;
        }

        $preference = $this->consentService->preferenceFor($request, 'analytics', 'web');
        $isAccountConsented = $preference?->subject_type === 'account'
            || ($preference === null && $request->user() instanceof User && $request->user()->analytics_consent);
        $deviceHash = $isAccountConsented ? null : $this->consentService->deviceSubjectId($request);
        if (! $isAccountConsented && $deviceHash === null) {
            $deviceHash = hash('sha256', (string) $request->session()->getId());
        }

        DB::transaction(function () use ($referralCode, $campaign, $order, $request, $attributedAt, $expiresAt, $isAccountConsented, $deviceHash): void {
            $priorAttribution = ReferralAttribution::query()
                ->where('creator_campaign_id', $campaign->getKey())
                ->whereIn('status', ['attributed', 'converted', 'deduplicated', 'review_hold'])
                ->where('attributed_at', '>=', now()->subDays(30))
                ->where(function ($query) use ($isAccountConsented, $request, $deviceHash): void {
                    if ($isAccountConsented && $request->user() !== null) {
                        $query->where('user_id', $request->user()->getAuthIdentifier());
                    } elseif ($deviceHash !== null) {
                        $query->where('device_hash', $deviceHash);
                    }
                })
                ->first();
            $hasDeviceCluster = ! $isAccountConsented
                && $deviceHash !== null
                && $priorAttribution?->device_hash !== null;
            $attribution = ReferralAttribution::query()->firstOrCreate(
                ['order_id' => $order->getKey()],
                [
                    'referral_code_id' => $referralCode->getKey(),
                    'creator_campaign_id' => $campaign->getKey(),
                    'creator_profile_id' => $campaign->creator_profile_id,
                    'user_id' => $isAccountConsented ? $request->user()?->getAuthIdentifier() : null,
                    'device_hash' => $isAccountConsented ? null : $deviceHash,
                    'status' => $priorAttribution === null
                        ? 'attributed'
                        : ($hasDeviceCluster ? 'review_hold' : 'deduplicated'),
                    'attributed_at' => $attributedAt,
                    'expires_at' => $expiresAt,
                    'correlation_id' => (string) Str::uuid(),
                ],
            );

            if ($attribution->wasRecentlyCreated && $attribution->status !== 'deduplicated') {
                $netSubtotal = max(0, (float) $order->subtotal - (float) $order->discount_amount);
                $rewardAmount = $campaign->reward_type === 'fixed'
                    ? min((float) $campaign->reward_value, $netSubtotal)
                    : round($netSubtotal * min(50, (float) $campaign->reward_value) / 100, 2);

                $attribution->reward()->create([
                    'order_id' => $order->getKey(),
                    'creator_profile_id' => $campaign->creator_profile_id,
                    'amount' => max(0, $rewardAmount),
                    'status' => $hasDeviceCluster ? 'review_hold' : 'held',
                    'eligible_at' => null,
                    'reason' => $hasDeviceCluster
                        ? 'Multiple attributed orders from the same device require manual review.'
                        : 'Awaiting order fulfillment and return-window expiry.',
                ]);
            }
        }, attempts: 3);

        $request->session()->forget('growth_referral_last_touch');
    }

    private function campaignIsAvailable(?CreatorCampaign $campaign): bool
    {
        return $campaign !== null
            && $campaign->status === 'published'
            && ($campaign->starts_at === null || $campaign->starts_at->isPast())
            && ($campaign->ends_at === null || $campaign->ends_at->isFuture());
    }
}
