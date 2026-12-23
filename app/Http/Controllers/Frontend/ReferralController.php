<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ReferralCode;
use App\Services\ConsentService;
use App\Services\ReferralTrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function visit(
        Request $request,
        ReferralCode $referralCode,
        ConsentService $consentService,
        ReferralTrackingService $referralTracking,
    ): RedirectResponse {
        $captured = $referralTracking->capture($request, $referralCode);

        if (! $captured && ! $consentService->allows($request, 'analytics', 'web')) {
            return to_route('home')->with('status', 'Referral attribution is not saved without analytics permission. You can continue shopping with the contextual storefront.');
        }

        return to_route('home')
            ->with($captured ? 'success' : 'status', $captured
                ? 'Creator referral applied for this visit.'
                : 'This creator campaign is not currently available. Browse the store for other offers.');
    }
}
