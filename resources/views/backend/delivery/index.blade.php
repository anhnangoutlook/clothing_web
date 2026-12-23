@extends('backend.layouts.app')

@section('title', __('admin.delivery.title'))
@section('heading', __('admin.delivery.title'))

@section('content')
@php
    $freeDeliveryEnabled = filter_var(old('free_delivery_enabled', $settings['free_delivery_enabled'] ?? '0'), FILTER_VALIDATE_BOOLEAN);
@endphp
<div class="mb-6">
    <h2 class="text-2xl font-semibold">{{ __('admin.delivery.heading') }}</h2>
    <p class="mt-1 text-sm text-slate-500">{{ __('admin.delivery.description') }}</p>
</div>
<form method="POST" action="{{ route('admin.delivery.update') }}" data-ajax-delivery-settings class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
    @csrf
    @method('PUT')
    <div class="grid gap-6 sm:grid-cols-2">
        <label class="text-sm font-medium text-slate-700">{{ __('admin.delivery.standard_fee') }}
            <input type="number" name="delivery_fee" value="{{ old('delivery_fee', $settings['delivery_fee'] ?? '2.50') }}" min="0" max="1000000" step="0.01" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
            <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('admin.delivery.fee_help') }}</span>
        </label>
        <label class="text-sm font-medium text-slate-700">{{ __('admin.delivery.free_minimum') }}
            <input type="number" name="free_delivery_min_order" value="{{ old('free_delivery_min_order', $settings['free_delivery_min_order'] ?? '50.00') }}" min="0" max="1000000" step="0.01" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
            <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('admin.delivery.minimum_help') }}</span>
        </label>
        <label class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 text-sm sm:col-span-2">
            <input type="hidden" name="free_delivery_enabled" value="0">
            <input type="checkbox" name="free_delivery_enabled" value="1" @checked($freeDeliveryEnabled) class="mt-0.5 h-4 w-4 accent-[#26d09c]">
            <span><span class="block font-semibold text-slate-800">{{ __('admin.delivery.free_all') }}</span><span class="mt-1 block text-xs font-normal text-slate-500">{{ __('admin.delivery.free_all_help') }}</span></span>
        </label>
        <label class="text-sm font-medium text-slate-700 sm:col-span-2">{{ __('admin.delivery.estimated_note') }}
            <input type="text" name="delivery_estimated_text" value="{{ old('delivery_estimated_text', $settings['delivery_estimated_text'] ?? __('admin.delivery.estimated_default')) }}" maxlength="255" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
            <span class="mt-1 block text-xs font-normal text-slate-500">{{ __('admin.delivery.estimated_help') }}</span>
        </label>
    </div>
    <div class="mt-7 flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-700">{{ __('admin.delivery.save') }}</button>
        <p class="text-xs text-slate-500">{{ __('admin.delivery.currency_help') }}</p>
    </div>
</form>
@endsection
