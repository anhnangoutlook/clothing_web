<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\LocalOffer;
use App\Models\LocalStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocalOfferAdminController extends Controller
{
    public function index(): View
    {
        $stores = LocalStore::query()->withCount('offers')->orderBy('name')->get();
        $offers = LocalOffer::query()->with('store')->latest()->paginate(25);

        return view('backend.growth.local-offers', compact('stores', 'offers'));
    }

    public function storeStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'region' => ['required', 'string', 'max:120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'radius_meters' => ['required', 'integer', 'between:100,50000'],
            'opens_at' => ['nullable', 'date_format:H:i', 'required_with:closes_at'],
            'closes_at' => ['nullable', 'date_format:H:i', 'required_with:opens_at'],
            'timezone' => ['required', 'timezone'],
            'is_active' => ['required', 'boolean'],
        ]);
        LocalStore::query()->create($validated);

        return back()->with('success', 'Local store saved.');
    }

    public function storeOffer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'local_store_id' => ['required', 'exists:local_stores,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:4000'],
            'offer_type' => ['required', Rule::in(['percent', 'fixed'])],
            'offer_value' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'stock_limit' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'max_redemptions' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'holdout_percent' => ['required', 'integer', 'between:0,50'],
            'is_active' => ['required', 'boolean'],
        ]);
        if ($validated['offer_type'] === 'percent' && (float) $validated['offer_value'] > 100) {
            return back()->withErrors(['offer_value' => 'Percentage offers cannot exceed 100%.'])->withInput();
        }
        LocalOffer::query()->create($validated);

        return back()->with('success', 'Local offer saved.');
    }

    public function toggleOffer(Request $request, LocalOffer $localOffer): RedirectResponse
    {
        $validated = $request->validate(['is_active' => ['required', 'boolean']]);
        $localOffer->update(['is_active' => $validated['is_active']]);

        return back()->with('success', $localOffer->is_active ? 'Local offer activated.' : 'Local offer paused.');
    }
}
