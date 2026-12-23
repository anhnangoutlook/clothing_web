<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\StoreSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function index(): View
    {
        $settings = StoreSetting::query()->pluck('value', 'key');
        request()->attributes->set('store_settings', $settings);

        return view('backend.delivery.index', ['settings' => $settings->all()]);
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'delivery_fee' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'free_delivery_enabled' => ['required', 'boolean'],
            'free_delivery_min_order' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'delivery_estimated_text' => ['required', 'string', 'max:255'],
        ]);
        $validated['delivery_fee'] = number_format((float) $validated['delivery_fee'], 2, '.', '');
        $validated['free_delivery_enabled'] = $request->boolean('free_delivery_enabled') ? '1' : '0';
        $validated['free_delivery_min_order'] = number_format((float) $validated['free_delivery_min_order'], 2, '.', '');

        $previousSettings = StoreSetting::query()
            ->whereIn('key', array_keys($validated))
            ->pluck('value', 'key');
        $changedSettings = [];

        foreach ($validated as $key => $value) {
            if ((string) ($previousSettings->get($key) ?? '') !== (string) $value) {
                $changedSettings[] = $key;
            }
        }

        DB::transaction(function () use ($validated, $changedSettings): void {
            $deliveryFeeSetting = null;

            foreach ($validated as $key => $value) {
                $setting = StoreSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
                if ($key === 'delivery_fee') {
                    $deliveryFeeSetting = $setting;
                }
            }

            if ($changedSettings !== [] && $deliveryFeeSetting !== null) {
                ActivityLog::record('delivery_settings_updated', 'Updated delivery settings: '.implode(', ', $changedSettings).'.', $deliveryFeeSetting);
            }
        });

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Delivery settings saved.']);
        }

        return to_route('admin.delivery.index')->with('success', 'Delivery settings saved.');
    }
}
