<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CurrencyPreferenceController extends Controller
{
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate(['currency' => ['required', 'in:USD,KHR']]);
        $request->session()->put('currency', $validated['currency']);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'currency' => $validated['currency'],
                'exchangeRate' => (float) (StoreSetting::query()->where('key', 'currency_exchange_rate')->value('value') ?? 4100),
                'message' => 'Currency updated.',
            ]);
        }

        return back()->with('success', 'Currency updated.');
    }
}
