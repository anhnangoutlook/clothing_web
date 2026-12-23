<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ConsentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConsentPreferencesController extends Controller
{
    public function update(Request $request, ConsentService $consentService): JsonResponse
    {
        $validated = $request->validate([
            'scope' => ['required', Rule::in(['account', 'device'])],
            'merge_device_preferences' => ['sometimes', 'boolean'],
            'preferences' => ['required', 'array', 'min:1', 'max:20'],
            'preferences.*.purpose' => ['required', Rule::in(array_keys(ConsentService::PURPOSE_CHANNELS))],
            'preferences.*.channel' => ['required', 'string', 'max:24'],
            'preferences.*.granted' => ['required', 'boolean'],
        ]);

        foreach ($validated['preferences'] as $index => $choice) {
            if (! in_array($choice['channel'], ConsentService::PURPOSE_CHANNELS[$choice['purpose']], true)) {
                return response()->json([
                    'message' => 'The selected channel is not valid for this purpose.',
                    'errors' => ["preferences.$index.channel" => ['The selected channel is not valid for this purpose.']],
                ], 422);
            }
        }

        if (($validated['merge_device_preferences'] ?? false) && $validated['scope'] !== 'account') {
            return response()->json([
                'message' => 'Device choices can only be merged when saving account preferences.',
            ], 422);
        }

        $deviceToken = $consentService->save($request, $validated['preferences'], $validated['scope']);
        $mergedCount = ($validated['merge_device_preferences'] ?? false)
            ? $consentService->mergeDevicePreferences($request)
            : 0;

        return response()->json([
            'saved' => true,
            'device_token' => $validated['scope'] === 'device' ? $deviceToken : null,
            'merged_preferences' => $mergedCount,
        ]);
    }
}
