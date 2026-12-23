@extends('backend.layouts.app')

@section('title', __('admin.settings.title'))
@section('heading', __('admin.settings.title'))

@section('content')
@php($faviconUrl = $settings->get('favicon_url'))
<div class="mb-6"><h2 class="text-2xl font-semibold">{{ __('admin.settings.heading') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.settings.description') }}</p></div>
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
    @csrf
    @method('PUT')
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="text-sm font-medium">{{ __('admin.settings.store_name') }}<input name="store_name" value="{{ old('store_name', $settings->get('store_name', 'Fashion')) }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.settings.currency_symbol') }}<input name="currency_symbol" value="{{ old('currency_symbol', $settings->get('currency_symbol', '$')) }}" required maxlength="8" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.settings.exchange_rate') }}<input type="number" name="currency_exchange_rate" value="{{ old('currency_exchange_rate', $settings->get('currency_exchange_rate', '4100')) }}" min="0.0001" max="10000000" step="0.01" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.settings.tax_rate') }}<input type="number" name="tax_rate" value="{{ old('tax_rate', $settings->get('tax_rate', '0')) }}" min="0" max="100" step="0.01" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <div class="sm:col-span-2"><h3 class="font-semibold">{{ __('admin.settings.bank_details') }}</h3><p class="mt-1 text-xs text-slate-500">{{ __('admin.settings.bank_help') }}</p></div>
        <label class="text-sm font-medium">{{ __('admin.settings.bank_name') }}<input name="bank_transfer_bank_name" value="{{ old('bank_transfer_bank_name', $settings->get('bank_transfer_bank_name')) }}" maxlength="120" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.settings.account_name') }}<input name="bank_transfer_account_name" value="{{ old('bank_transfer_account_name', $settings->get('bank_transfer_account_name')) }}" maxlength="120" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.settings.account_number') }}<input name="bank_transfer_account_number" value="{{ old('bank_transfer_account_number', $settings->get('bank_transfer_account_number')) }}" maxlength="64" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.settings.logo_url') }}<input type="url" name="logo_url" value="{{ old('logo_url', $settings->get('logo_url') && str_starts_with($settings->get('logo_url'), 'http') ? $settings->get('logo_url') : '') }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.settings.upload_logo') }}<input type="file" name="logo_upload" accept="image/*" class="mt-2 block w-full rounded-xl border border-slate-200 p-3"></label>
        <label class="flex items-center gap-3 text-sm sm:col-span-2"><input type="checkbox" name="remove_logo" value="1" class="h-4 w-4 accent-rose-600"> {{ __('admin.settings.remove_logo') }}</label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.settings.favicon_url') }}<input type="url" name="favicon_url" value="{{ old('favicon_url', $faviconUrl && str_starts_with($faviconUrl, 'http') ? $faviconUrl : '') }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <div class="sm:col-span-2">
            <label class="block text-sm font-medium">{{ __('admin.settings.upload_favicon') }}</label>
            <input type="file" name="favicon_upload" accept=".ico,.png,.jpg,.jpeg,.webp,image/x-icon,image/png,image/jpeg,image/webp" class="mt-2 block w-full rounded-xl border border-slate-200 p-3">
            <p class="mt-1 text-xs text-slate-500">{{ __('admin.settings.favicon_help') }}</p>
            @if ($faviconUrl)
                <img src="{{ str_starts_with($faviconUrl, 'http') ? $faviconUrl : asset('storage/'.$faviconUrl) }}" alt="{{ __('admin.settings.current_favicon') }}" class="mt-3 h-8 w-8 object-contain">
            @endif
        </div>
        <label class="flex items-center gap-3 text-sm sm:col-span-2"><input type="checkbox" name="remove_favicon" value="1" class="h-4 w-4 accent-rose-600"> {{ __('admin.settings.remove_favicon') }}</label>
        <label class="text-sm font-medium">{{ __('admin.settings.contact_email') }}<input type="email" name="contact_email" value="{{ old('contact_email', $settings->get('contact_email')) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium">{{ __('admin.settings.contact_phone') }}<input name="contact_phone" value="{{ old('contact_phone', $settings->get('contact_phone')) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.settings.contact_address') }}<textarea name="contact_address" rows="2" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('contact_address', $settings->get('contact_address')) }}</textarea></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.settings.about_content') }}<textarea name="about_content" rows="6" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('about_content', $settings->get('about_content')) }}</textarea></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.settings.footer_text') }}<textarea name="footer_text" rows="3" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('footer_text', $settings->get('footer_text')) }}</textarea></label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.settings.privacy_policy') }}<textarea name="privacy_consent_policy" rows="5" maxlength="12000" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('privacy_consent_policy', $settings->get('privacy_consent_policy')) }}</textarea></label>
    </div>
    <div class="mt-7"><button class="rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white">{{ __('admin.settings.save') }}</button></div>
</form>
@endsection
