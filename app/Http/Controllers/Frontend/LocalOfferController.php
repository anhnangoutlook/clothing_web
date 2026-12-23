<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\LocalOffer;
use App\Models\LocalStore;
use App\Services\ConsentService;
use App\Services\LocalOfferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocalOfferController extends Controller
{
    public function index(Request $request, LocalOfferService $offerService, ConsentService $consentService): View
    {
        $locationNotice = null;
        if ($request->hasAny(['latitude', 'longitude']) && ! $consentService->allows($request, 'location', 'web')) {
            $locationNotice = 'Precise location is off. Choose a region below, or enable location permission in privacy preferences.';
        }

        return $this->offersView(
            request: $request,
            offerService: $offerService,
            region: null,
            latitude: null,
            longitude: null,
            locationNotice: $locationNotice,
            canUsePreciseLocation: $consentService->allows($request, 'location', 'web'),
        );
    }

    public function check(
        Request $request,
        LocalOfferService $offerService,
        ConsentService $consentService,
    ): View {
        $validated = $request->validate([
            'region' => ['nullable', 'string', 'max:120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
        ]);
        $latitude = isset($validated['latitude']) ? (float) $validated['latitude'] : null;
        $longitude = isset($validated['longitude']) ? (float) $validated['longitude'] : null;
        $locationNotice = null;

        if ($latitude !== null && ! $consentService->allows($request, 'location', 'web')) {
            $latitude = null;
            $longitude = null;
            $locationNotice = 'Precise location is not enabled. Choose a region to check local availability.';
        }

        return $this->offersView(
            request: $request,
            offerService: $offerService,
            region: isset($validated['region']) ? trim($validated['region']) : null,
            latitude: $latitude,
            longitude: $longitude,
            locationNotice: $locationNotice,
            canUsePreciseLocation: $consentService->allows($request, 'location', 'web'),
        );
    }

    public function redeem(
        Request $request,
        LocalOffer $localOffer,
        LocalOfferService $offerService,
    ): RedirectResponse {
        $validated = $request->validate([
            'region' => ['nullable', 'string', 'max:120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
        ]);
        $redemption = $offerService->redeem(
            $request,
            $localOffer,
            isset($validated['region']) ? trim($validated['region']) : null,
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null,
        );

        return to_route('local-offers.index', array_filter([
            'region' => $validated['region'] ?? null,
        ]))->with('claim_code', $redemption->claim_code)
            ->with('success', 'Offer claimed. Show this code at the selected store before it expires.');
    }

    private function offersView(
        Request $request,
        LocalOfferService $offerService,
        ?string $region,
        ?float $latitude,
        ?float $longitude,
        ?string $locationNotice,
        bool $canUsePreciseLocation,
    ): View {
        $offers = LocalOffer::query()
            ->with('store')
            ->whereHas('store', fn ($query) => $query->where('is_active', true))
            ->orderByDesc('starts_at')
            ->limit(40)
            ->get()
            ->map(function (LocalOffer $offer) use ($request, $offerService, $region, $latitude, $longitude): array {
                $group = $offerService->groupFor($request, $offer);
                $availability = $offerService->availability($offer, $region, $latitude, $longitude);
                if ($group === 'control') {
                    $availability = [
                        'available' => false,
                        'reason' => 'This offer is not available in this experience. Browse other local offers for an alternative.',
                    ];
                }

                return [
                    'offer' => $offer,
                    'available' => $availability['available'],
                    'reason' => $availability['reason'],
                    'group' => $group,
                ];
            });
        foreach ($offers->unique(fn (array $item): int => (int) $item['offer']->local_store_id) as $item) {
            $offerService->recordStoreVisit($request, $item['offer'], $item['group']);
        }
        $availableOffers = $offers->where('available', true)->take(4);
        $regions = LocalStore::query()
            ->where('is_active', true)
            ->orderBy('region')
            ->distinct()
            ->pluck('region');

        return view('frontend.offers.local', compact(
            'offers',
            'availableOffers',
            'regions',
            'region',
            'latitude',
            'longitude',
            'locationNotice',
            'canUsePreciseLocation',
        ));
    }
}
