<?php

namespace App\Services;

use App\Models\LocalOffer;
use App\Models\LocalOfferRedemption;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LocalOfferService
{
    public function __construct(
        private readonly ConsentService $consentService,
        private readonly GrowthExperimentAssigner $experimentAssigner,
        private readonly BusinessEventRecorder $events,
    ) {}

    /**
     * @return array{available: bool, reason: ?string}
     */
    public function availability(
        LocalOffer $offer,
        ?string $region,
        ?float $latitude,
        ?float $longitude,
    ): array {
        $offer->loadMissing('store');
        $store = $offer->store;
        if (! $offer->is_active || ! $store->is_active) {
            return ['available' => false, 'reason' => 'This offer is no longer active.'];
        }
        if ($offer->starts_at->isFuture() || $offer->ends_at->isPast()) {
            return ['available' => false, 'reason' => 'This offer is outside its valid time window.'];
        }
        if ($offer->stock_limit !== null && $offer->stock_claimed >= $offer->stock_limit) {
            return ['available' => false, 'reason' => 'This offer has reached its available stock.'];
        }
        if ($offer->max_redemptions !== null && $offer->redemptions_count >= $offer->max_redemptions) {
            return ['available' => false, 'reason' => 'This offer has reached its redemption limit.'];
        }
        if ($region === null && $latitude === null) {
            return ['available' => false, 'reason' => 'Choose a region or allow a one-time approximate location check to see local availability.'];
        }
        if ($region !== null && mb_strtolower(trim($region)) !== mb_strtolower(trim($store->region))) {
            return ['available' => false, 'reason' => 'This offer is only available in '.$store->region.'.'];
        }

        if (($latitude === null) !== ($longitude === null)) {
            return ['available' => false, 'reason' => 'A complete location check could not be completed.'];
        }
        if ($latitude !== null && $longitude !== null) {
            if ($store->latitude === null || $store->longitude === null) {
                return ['available' => false, 'reason' => 'This store has no location coverage configured yet.'];
            }
            $coarseLatitude = round($latitude, 3);
            $coarseLongitude = round($longitude, 3);
            if ($this->distanceMeters($coarseLatitude, $coarseLongitude, (float) $store->latitude, (float) $store->longitude) > $store->radius_meters) {
                return ['available' => false, 'reason' => 'You are outside this store’s local offer area.'];
            }
        }

        if (! $this->storeIsOpen($store->opens_at, $store->closes_at, $store->timezone)) {
            return ['available' => false, 'reason' => 'The store is currently closed. Check again during store hours.'];
        }

        return ['available' => true, 'reason' => null];
    }

    public function groupFor(Request $request, LocalOffer $offer): ?string
    {
        return $this->experimentAssigner->assign(
            $request,
            'local_offer',
            (int) $offer->getKey(),
            (int) $offer->holdout_percent,
        );
    }

    public function recordStoreVisit(Request $request, LocalOffer $offer, ?string $group): void
    {
        $this->events->record(
            $request,
            'StoreVisited',
            'local_store',
            $offer->local_store_id,
            'web',
            ['offer_id' => (int) $offer->getKey(), 'group' => $group ?? 'contextual'],
        );
    }

    public function redeem(
        Request $request,
        LocalOffer $offer,
        ?string $region,
        ?float $latitude,
        ?float $longitude,
    ): LocalOfferRedemption {
        if ($latitude !== null && ! $this->consentService->allows($request, 'location', 'web')) {
            throw ValidationException::withMessages([
                'location' => 'Allow location use in your privacy preferences before using a precise location check.',
            ]);
        }

        $group = $this->groupFor($request, $offer);
        if ($group === 'control') {
            throw ValidationException::withMessages([
                'offer' => 'This offer is unavailable in your current experience. You can still browse other local offers.',
            ]);
        }

        $redemption = DB::transaction(function () use ($request, $offer, $region, $latitude, $longitude): LocalOfferRedemption {
            $lockedOffer = LocalOffer::query()->lockForUpdate()->findOrFail($offer->getKey());
            $status = $this->availability($lockedOffer, $region, $latitude, $longitude);
            if (! $status['available']) {
                throw ValidationException::withMessages(['offer' => $status['reason']]);
            }

            $deviceHash = $this->consentService->allows($request, 'analytics', 'web')
                ? $this->consentService->deviceSubjectId($request)
                : null;
            $userId = $request->user()?->getAuthIdentifier();
            $existing = null;
            if ($userId !== null || $deviceHash !== null) {
                $existing = $lockedOffer->redemptions()
                    ->where('expires_at', '>', now())
                    ->where(function ($query) use ($deviceHash, $userId): void {
                        if ($userId !== null) {
                            $query->where('user_id', $userId);
                        }
                        if ($deviceHash !== null) {
                            $query->orWhere('device_hash', $deviceHash);
                        }
                    })
                    ->first();
            }
            if ($existing !== null) {
                return $existing;
            }

            $expiresAt = min($lockedOffer->ends_at->getTimestamp(), now()->addDay()->getTimestamp());
            $redemption = $lockedOffer->redemptions()->create([
                'user_id' => $userId,
                'device_hash' => $userId === null ? $deviceHash : null,
                'claim_code' => Str::upper(Str::random(16)),
                'status' => 'claimed',
                'claimed_at' => now(),
                'expires_at' => Carbon::createFromTimestamp($expiresAt),
            ]);
            $lockedOffer->increment('stock_claimed');
            $lockedOffer->increment('redemptions_count');

            return $redemption;
        }, attempts: 3);

        if ($redemption->wasRecentlyCreated) {
            $this->events->record(
                $request,
                'OfferRedeemed',
                'local_offer',
                $offer->getKey(),
                'web',
                ['redemption_id' => (int) $redemption->getKey()],
            );
        }

        return $redemption;
    }

    private function storeIsOpen(?string $opensAt, ?string $closesAt, string $timezone): bool
    {
        if ($opensAt === null || $closesAt === null) {
            return true;
        }

        $localTime = now($timezone)->format('H:i:s');
        if ($opensAt <= $closesAt) {
            return $localTime >= $opensAt && $localTime <= $closesAt;
        }

        return $localTime >= $opensAt || $localTime <= $closesAt;
    }

    private function distanceMeters(float $latitude, float $longitude, float $storeLatitude, float $storeLongitude): float
    {
        $earthRadiusMeters = 6_371_000;
        $latitudeDelta = deg2rad($storeLatitude - $latitude);
        $longitudeDelta = deg2rad($storeLongitude - $longitude);
        $a = sin($latitudeDelta / 2) ** 2
            + cos(deg2rad($latitude)) * cos(deg2rad($storeLatitude)) * sin($longitudeDelta / 2) ** 2;

        return $earthRadiusMeters * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
