<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoreSettingController extends Controller
{
    public function edit(): View
    {
        return view('backend.settings.edit', [
            'settings' => StoreSetting::pluck('value', 'key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'logo_url' => ['nullable', 'url', 'max:2048'],
            'logo_upload' => ['nullable', 'image', 'max:5120'],
            'remove_logo' => ['nullable', 'boolean'],
            'favicon_url' => ['nullable', 'url', 'max:2048'],
            'favicon_upload' => ['nullable', 'file', 'mimes:ico,png,jpg,jpeg,webp', 'max:1024'],
            'remove_favicon' => ['nullable', 'boolean'],
            'about_content' => ['nullable', 'string', 'max:20000'],
            'footer_text' => ['nullable', 'string', 'max:1000'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'currency_symbol' => ['required', 'string', 'max:8'],
            'currency_exchange_rate' => ['required', 'numeric', 'min:0.0001', 'max:10000000'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'bank_transfer_bank_name' => ['nullable', 'string', 'max:120'],
            'bank_transfer_account_name' => ['nullable', 'string', 'max:120'],
            'bank_transfer_account_number' => ['nullable', 'string', 'max:64'],
            'privacy_consent_policy' => ['nullable', 'string', 'max:12000'],
        ]);
        $previousSettings = StoreSetting::pluck('value', 'key');

        if ($request->hasFile('logo_upload')) {
            $validated['logo_url'] = $request->file('logo_upload')->store('settings', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $validated['logo_url'] = null;
        } elseif (blank($validated['logo_url'] ?? null)) {
            unset($validated['logo_url']);
        }
        if ($request->hasFile('favicon_upload')) {
            $validated['favicon_url'] = $request->file('favicon_upload')->store('settings', 'public');
        } elseif ($request->boolean('remove_favicon')) {
            $validated['favicon_url'] = null;
        } elseif (blank($validated['favicon_url'] ?? null)) {
            unset($validated['favicon_url']);
        }
        unset($validated['logo_upload'], $validated['remove_logo'], $validated['favicon_upload'], $validated['remove_favicon']);

        $changedSettings = [];
        foreach ($validated as $key => $value) {
            if ((string) ($previousSettings->get($key) ?? '') !== (string) ($value ?? '')) {
                $changedSettings[] = $key;
            }
        }

        DB::transaction(function () use ($validated, $changedSettings): void {
            $storeNameSetting = null;
            foreach ($validated as $key => $value) {
                $setting = StoreSetting::updateOrCreate(['key' => $key], ['value' => $value]);
                if ($key === 'store_name') {
                    $storeNameSetting = $setting;
                }
            }

            if ($changedSettings !== [] && $storeNameSetting !== null) {
                ActivityLog::record('store_settings_updated', 'Updated store settings: '.implode(', ', $changedSettings).'.', $storeNameSetting);
            }
        });

        return to_route('admin.settings.edit')->with('success', 'Store settings saved.');
    }
}
