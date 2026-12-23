<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ConsentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CookieConsentController extends Controller
{
    public function store(Request $request, ConsentService $consentService): RedirectResponse
    {
        $validated = $request->validate(['consent' => ['required', 'in:accepted,rejected']]);
        $analyticsConsent = $validated['consent'] === 'accepted';
        $deviceToken = $consentService->save(
            $request,
            [['purpose' => 'analytics', 'channel' => 'web', 'granted' => $analyticsConsent]],
            $request->user() === null ? 'device' : 'account',
        );
        $response = back()->with('success', 'Privacy preferences saved.');

        return $deviceToken === null
            ? $response
            : $response->withCookie(cookie('growth_device', $deviceToken, 525600, '/', null, $request->isSecure(), true, false, 'lax'));
    }
}
