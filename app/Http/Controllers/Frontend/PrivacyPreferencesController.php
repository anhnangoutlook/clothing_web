<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ConsentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PrivacyPreferencesController extends Controller
{
    public function edit(Request $request, ConsentService $consentService): View
    {
        $scope = $request->string('scope')->toString();
        if (! in_array($scope, ['account', 'device'], true)) {
            $scope = $request->user() === null ? 'device' : 'account';
        }

        return view('frontend.privacy.preferences', [
            'purposes' => ConsentService::PURPOSE_CHANNELS,
            'preferences' => $consentService->choicesFor($request, $scope),
            'scope' => $request->user() === null ? 'device' : $scope,
        ]);
    }

    public function update(Request $request, ConsentService $consentService): RedirectResponse
    {
        $validated = $request->validate([
            'scope' => ['required', Rule::in(['account', 'device'])],
            'preferences' => ['required', 'array', 'min:1', 'max:20'],
            'preferences.*.purpose' => ['required', Rule::in(array_keys(ConsentService::PURPOSE_CHANNELS))],
            'preferences.*.channel' => ['required', 'string', 'max:24'],
            'preferences.*.granted' => ['required', 'boolean'],
        ]);

        foreach ($validated['preferences'] as $index => $choice) {
            if (! in_array($choice['channel'], ConsentService::PURPOSE_CHANNELS[$choice['purpose']], true)) {
                return back()
                    ->withErrors(["preferences.$index.channel" => 'The selected channel is not valid for this purpose.'])
                    ->withInput();
            }
        }

        $deviceToken = $consentService->save(
            $request,
            $validated['preferences'],
            $validated['scope'],
        );
        $response = to_route('privacy.preferences', ['scope' => $validated['scope']])
            ->with('success', 'Your privacy preferences were saved.');

        return $deviceToken === null
            ? $response
            : $response->withCookie(cookie('growth_device', $deviceToken, 525600, '/', null, $request->isSecure(), true, false, 'lax'));
    }

    public function mergeDevice(Request $request, ConsentService $consentService): RedirectResponse
    {
        abort_unless($request->user() !== null, 403);
        $validated = $request->validate(['merge_device_preferences' => ['accepted']]);
        $mergedCount = $consentService->mergeDevicePreferences($request);

        return back()->with(
            $mergedCount > 0 ? 'success' : 'status',
            $mergedCount > 0
                ? 'Device choices merged into your account where no account choice already existed.'
                : 'No unmerged device choices were found.',
        );
    }
}
