@extends('frontend.layouts.master')

@section('title', __('shop.checkout.title').' — Fashion')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('content')
@php
    $selectedPaymentMethod = old('payment_method', $khqrLimitReached ? 'bank_transfer' : 'cod');
    $selectedPaymentMethod = $selectedPaymentMethod === 'cash' ? 'cod' : $selectedPaymentMethod;
    if ($khqrLimitReached) {
        $selectedPaymentMethod = 'bank_transfer';
    } elseif (! in_array($selectedPaymentMethod, ['khqr', 'cod', 'wallet'], true)) {
        $selectedPaymentMethod = 'cod';
    }
    if ($selectedPaymentMethod === 'wallet' && ! $walletCanPay) {
        $selectedPaymentMethod = 'cod';
    }
    $paymentMethods = [
        'khqr' => [
            'icon' => asset('img/bakongqr.png'),
            'title' => __('shop.checkout.methods.khqr.title'),
            'description' => __('shop.checkout.methods.khqr.description'),
            'display' => __('shop.checkout.methods.khqr.display'),
        ],
        'cod' => [
            'icon' => asset('img/money.png'),
            'title' => __('shop.checkout.methods.cod.title'),
            'description' => __('shop.checkout.methods.cod.description'),
            'display' => __('shop.checkout.methods.cod.display'),
        ],
        'wallet' => [
            'icon' => asset('img/wallet.png'),
            'title' => __('shop.checkout.methods.wallet.title'),
            'description' => __('shop.checkout.methods.wallet.description', ['amount' => '$'.number_format((float) $walletBalance, 2)]),
            'display' => __('shop.checkout.methods.wallet.display', ['amount' => '$'.number_format((float) $walletBalance, 2)]),
        ],
    ];
    if ($khqrLimitReached) {
        $paymentMethods['bank_transfer'] = [
            'icon' => asset('img/money.png'),
            'title' => __('shop.checkout.methods.bank_transfer.title'),
            'description' => __('shop.checkout.methods.bank_transfer.description'),
            'display' => __('shop.checkout.methods.bank_transfer.display'),
        ];
    }
    $selectedPayment = $paymentMethods[$selectedPaymentMethod];
    $selectedShippingAddress = $selectedAddress
        ? collect([$selectedAddress->address_line, $selectedAddress->district_khan, $selectedAddress->province_city])->filter()->implode(', ')
        : (auth()->user()->city ?? '');
@endphp
<style>
    .payment-method-dropdown {
        position: relative;
        z-index: 20;
        width: 100%;
        margin-top: 8px;
    }
    .payment-method-trigger {
        display: flex;
        width: 100%;
        min-height: 56px;
        align-items: center;
        gap: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        background: #fff;
        padding: 10px 14px;
        color: #0f172a;
        text-align: left;
        transition: border-color 160ms ease, box-shadow 160ms ease;
    }
    .payment-method-trigger:hover {
        border-color: #94a3b8;
    }
    .payment-method-trigger:focus-visible {
        border-color: #f97316;
        outline: none;
        box-shadow: 0 0 0 3px rgb(249 115 22 / 20%);
    }
    .payment-method-trigger img {
        width: 24px;
        height: 24px;
        flex: 0 0 auto;
        border-radius: 4px;
        object-fit: contain;
    }
    .payment-method-current-label {
        min-width: 0;
        flex: 1;
        font-size: 14px;
        font-weight: 500;
    }
    .payment-method-chevron {
        width: 18px;
        height: 18px;
        flex: 0 0 auto;
        color: #64748b;
        transition: transform 160ms ease;
    }
    .payment-method-trigger[aria-expanded="true"] .payment-method-chevron {
        transform: rotate(180deg);
    }
    .payment-method-menu {
        position: absolute;
        bottom: calc(100% + 8px);
        right: 0;
        left: 0;
        z-index: 30;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #fff;
        padding: 6px;
        box-shadow: 0 16px 32px rgb(15 23 42 / 14%);
    }
    .payment-method-menu[hidden] {
        display: none;
    }
    .payment-method-option {
        display: flex;
        width: 100%;
        align-items: center;
        gap: 12px;
        border-radius: 10px;
        padding: 10px 12px;
        color: #334155;
        text-align: left;
        transition: background 140ms ease, color 140ms ease;
    }
    .payment-method-option:hover:not(:disabled) {
        background: #f8fafc;
    }
    .payment-method-option[aria-selected="true"] {
        background: #fff7ed;
        color: #c2410c;
    }
    .payment-method-option:disabled {
        cursor: not-allowed;
        opacity: 0.5;
    }
    .payment-method-option img {
        width: 28px;
        height: 28px;
        flex: 0 0 auto;
        border-radius: 5px;
        object-fit: contain;
    }
    .payment-method-option-copy {
        min-width: 0;
        flex: 1;
    }
    .payment-method-option-title {
        display: block;
        font-size: 14px;
        font-weight: 600;
    }
    .payment-method-option-description {
        display: block;
        margin-top: 2px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
    }
    .payment-method-check {
        color: #ea580c;
        font-size: 17px;
        font-weight: 700;
    }
    .checkout-payment-panel {
        max-height: 0;
        margin-top: 0;
        overflow: hidden;
        opacity: 0;
        transform: translateY(-8px);
        pointer-events: none;
        transition: max-height 280ms ease, margin-top 280ms ease, opacity 200ms ease, transform 200ms ease;
    }
    .checkout-payment-panel.is-visible {
        max-height: 1000px;
        margin-top: 16px;
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }
    .checkout-payment-panel[data-payment-panel="slip"].is-visible {
        margin-top: 8px;
    }
    .khqr-modal {
        position: fixed;
        inset: 0;
        z-index: 200;
        display: grid;
        place-items: center;
        padding: 16px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 180ms ease, visibility 180ms ease;
    }
    .khqr-modal[hidden] {
        display: none;
    }
    .khqr-modal.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }
    .khqr-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(10, 14, 20, 0.85);
        backdrop-filter: blur(10px);
    }
    .khqr-modal-dialog {
        position: relative;
        z-index: 1;
        width: 92%;
        max-width: 440px;
        max-height: 94dvh;
        overflow-y: auto;
        opacity: 0;
        transform: scale(0.96) translateY(8px);
        transition: opacity 180ms ease, transform 180ms ease;
    }
    .khqr-modal.is-open .khqr-modal-dialog {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
    .khqr-modal-topbar {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 3;
        width: 40px;
        height: 40px;
    }
    .khqr-countdown-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 999px;
        background: #f1f5f9;
        padding: 6px 16px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }
    .khqr-countdown-pill svg {
        width: 16px;
        height: 16px;
    }
    .khqr-modal-close {
        position: absolute;
        top: 0;
        right: 0;
        display: grid;
        width: 40px;
        height: 40px;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        font-size: 24px;
        line-height: 1;
        transition: background 160ms ease, transform 160ms ease;
    }
    .khqr-modal-close:hover {
        background: rgb(255 255 255 / 24%);
        transform: rotate(90deg);
    }
    .khqr-card {
        width: 100%;
        min-height: 580px;
        overflow: hidden;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.45);
    }
    .khqr-card-header {
        position: relative;
        display: grid;
        height: 68px;
        place-items: center;
        background: #E1232E;
    }
    .khqr-card-header img {
        width: auto;
        height: 32px;
        object-fit: contain;
    }
    .khqr-card-header::after {
        position: absolute;
        right: 18px;
        bottom: -12px;
        z-index: 2;
        width: 24px;
        height: 18px;
        background: #E1232E;
        clip-path: polygon(0 0, 100% 0, 100% 100%);
        content: "";
    }
    .khqr-merchant-section {
        padding: 18px 24px 14px;
    }
    .khqr-merchant-name {
        color: #111827;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }
    .khqr-amount {
        color: #0f172a;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
    }
    .khqr-amount-khr {
        color: #64748b;
        font-size: 14px;
        font-weight: 500;
    }
    .khqr-card-divider {
        border-top: 1.5px dashed #cbd5e1;
    }
    .khqr-qr-section {
        display: flex;
        justify-content: center;
        padding: 22px 24px 12px;
    }
    .khqr-qr-wrap {
        position: relative;
        display: grid;
        width: 280px;
        height: 280px;
        place-items: center;
        background: #fff;
    }
    .khqr-qr-code,
    .khqr-qr-code canvas,
    .khqr-qr-code img {
        display: block;
        width: 280px !important;
        height: 280px !important;
    }
    .khqr-emblem {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 56px;
        height: 56px;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #fff;
        object-fit: cover;
        transform: translate(-50%, -50%);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }
    .khqr-card-controls {
        text-align: center;
    }
    .khqr-card-controls [data-khqr-status] {
        color: #64748b;
        font-size: 12px;
    }
    .khqr-card-controls [data-khqr-received] {
        color: #15803d;
        font-size: 12px;
    }
    .khqr-action-row {
        display: flex;
        justify-content: center;
        gap: 12px;
        padding: 16px 20px 20px;
    }
    .khqr-card-download {
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        background: #fff;
        padding: 10px 20px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
        transition: background 160ms ease;
    }
    .khqr-card-download:hover {
        background: #f8fafc;
    }
    .khqr-card-cancel {
        border-radius: 999px;
        background: #f8fafc;
        padding: 10px 20px;
        color: #64748b;
        font-size: 14px;
        transition: background 160ms ease, color 160ms ease;
    }
    .khqr-card-cancel:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .khqr-status-dot {
        width: 8px;
        height: 8px;
        flex: 0 0 auto;
        border-radius: 50%;
        background: #f59e0b;
        animation: khqrStatusPulse 1.5s ease-in-out infinite;
    }
    @keyframes khqrStatusPulse {
        0%, 100% {
            opacity: 1;
            transform: scale(1);
        }
        50% {
            opacity: 0.45;
            transform: scale(0.78);
        }
    }
    body.khqr-modal-open {
        overflow: hidden;
    }
    .checkout-validation-error {
        border-color: #e11d48 !important;
        box-shadow: 0 0 0 2px rgb(225 29 72 / 20%) !important;
    }
    #checkout-address-map {
        height: 340px;
        width: 100%;
        border-radius: 14px;
        z-index: 0;
    }
    @media (prefers-reduced-motion: reduce) {
        .checkout-payment-panel {
            transition: none;
        }
        .khqr-modal,
        .khqr-modal-dialog,
        .khqr-modal-close {
            transition: none;
        }
        .khqr-status-dot {
            animation: none;
        }
    }
</style>
<section class="mx-auto max-w-[1280px] px-5 py-12 lg:px-10">
    <p class="text-xs font-bold uppercase tracking-[.25em] text-orange-600">{{ __('shop.checkout.eyebrow') }}</p>
    <h1 class="mt-2 text-4xl font-semibold">{{ __('shop.checkout.title') }}</h1>
    <form method="POST" action="{{ route('checkout.place') }}" enctype="multipart/form-data" data-checkout-form data-khqr-limit-reached="{{ $khqrLimitReached ? 'true' : 'false' }}" data-bank-transfer-bank-name="{{ $bankTransferBankName }}" data-bank-transfer-account-name="{{ $bankTransferAccountName }}" data-bank-transfer-account-number="{{ $bankTransferAccountNumber }}" class="mt-9 grid gap-9 lg:grid-cols-[1.4fr_1fr]">
        @csrf
        <input type="hidden" name="transaction_id" value="{{ old('transaction_id', $transactionId) }}">
        <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">
        <input type="hidden" name="payment_method" id="payment_method" value="{{ $selectedPaymentMethod }}">
        <input type="hidden" name="khqr_md5" id="khqr_md5" data-khqr-md5 value="{{ old('khqr_md5') }}">
        <input type="hidden" name="khqr_paid" id="khqr_paid" value="0">
        <div class="space-y-7">
            <section class="rounded-2xl border border-slate-200 p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold">{{ __('shop.checkout.delivery_details') }}</h2>
                    <a href="{{ route('profile.addresses.index') }}" class="text-sm font-semibold text-emerald-700">{{ __('shop.checkout.manage_addresses') }}</a>
                </div>
                <label class="mt-5 block text-sm font-medium text-slate-700">{{ __('shop.checkout.saved_address') }}
                    <select name="user_address_id" data-saved-address-picker data-profile-name="{{ auth()->user()->name }}" data-profile-phone="{{ auth()->user()->phone }}" data-profile-address="{{ auth()->user()->city }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3">
                        <option value="">{{ __('shop.checkout.different_address') }}</option>
                        @foreach ($addresses as $address)
                            <option
                                value="{{ $address->id }}"
                                data-recipient-name="{{ $address->recipient_name }}"
                                data-phone="{{ $address->phone }}"
                                data-address="{{ collect([$address->address_line, $address->district_khan, $address->province_city])->filter()->implode(', ') }}"
                                data-latitude="{{ $address->latitude }}"
                                data-longitude="{{ $address->longitude }}"
                                @selected($selectedAddress?->id === $address->id)
                            >{{ $address->label }}{{ $address->is_default ? ' · '.__('shop.checkout.default_address') : '' }} — {{ $address->recipient_name }}{{ $address->province_city ? ', '.$address->province_city : '' }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <label class="text-sm text-slate-600">{{ __('shop.checkout.full_name') }}<input name="shipping_name" value="{{ old('shipping_name', $selectedAddress?->recipient_name ?? auth()->user()->name ?? '') }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
                    <label class="text-sm text-slate-600">{{ __('shop.checkout.phone_number') }}<input name="shipping_phone" value="{{ old('shipping_phone', $selectedAddress?->phone ?? auth()->user()->phone ?? '') }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
                    <label class="text-sm text-slate-600 sm:col-span-2">{{ __('shop.checkout.delivery_address') }}<textarea name="shipping_address" rows="3" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('shipping_address', $selectedShippingAddress) }}</textarea></label>
                </div>
                <input type="hidden" name="shipping_lat" value="{{ old('shipping_lat', $selectedAddress?->latitude ?? '') }}">
                <input type="hidden" name="shipping_lng" value="{{ old('shipping_lng', $selectedAddress?->longitude ?? '') }}">
                <div class="mt-4 rounded-xl border border-slate-200 p-4">
                    <label class="block text-sm font-medium text-slate-700">{{ __('shop.checkout.address_name') }}
                        <input type="text" data-checkout-address-label value="Home" maxlength="30" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
                    </label>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" data-checkout-address-default class="h-4 w-4 accent-orange-500">
                            {{ __('shop.checkout.save_as_default') }}
                        </label>
                        <button type="button" data-checkout-address-save data-url="{{ route('profile.addresses.checkout') }}" class="rounded-full border border-emerald-700 px-4 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-50">{{ __('shop.checkout.save_address') }}</button>
                    </div>
                </div>
                <button type="button" data-checkout-map-toggle aria-expanded="false" class="mt-4 rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-slate-500">{{ __('shop.checkout.pick_on_map') }}</button>
                <div data-checkout-map-panel hidden class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex flex-wrap gap-2">
                        <input type="search" data-checkout-map-search placeholder="{{ __('shop.checkout.search_place') }}" class="min-w-[220px] flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm">
                        <button type="button" data-checkout-map-gps class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700">{{ __('shop.checkout.use_current_location') }}</button>
                    </div>
                    <div data-checkout-map-results class="mt-2 grid gap-1"></div>
                    <p data-checkout-map-status role="status" aria-live="polite" class="mt-3 min-h-5 text-xs text-slate-500">{{ __('shop.checkout.move_pin') }}</p>
                    <div id="checkout-address-map" class="mt-3" aria-label="{{ __('shop.checkout.choose_delivery_location') }}"></div>
                </div>
            </section>
            <section class="rounded-2xl border border-slate-200 p-6">
                <h2 class="text-lg font-semibold">{{ __('shop.checkout.payment_method_title') }}</h2>
                <label id="payment-method-label" class="mt-5 block text-sm font-medium text-slate-700">{{ __('shop.checkout.payment_method') }}</label>
                <div data-payment-method-dropdown class="payment-method-dropdown">
                    <select id="payment_method_select" data-payment-method class="sr-only" aria-hidden="true" tabindex="-1">
                        @foreach ($paymentMethods as $value => $paymentMethod)
                            <option value="{{ $value }}" @selected($selectedPaymentMethod === $value) @if ($value === 'bank_transfer' && ! $khqrLimitReached) hidden @endif @if ($value === 'khqr') @disabled($khqrLimitReached) @endif @if ($value === 'wallet') data-wallet-payment-option data-wallet-balance="{{ number_format($walletBalance, 2, '.', '') }}" @disabled(! $walletCanPay) @endif>{{ $value === 'wallet' ? __('shop.checkout.methods.wallet.display', ['amount' => '$'.number_format((float) $walletBalance, 2)]) : __('shop.checkout.methods.'.$value.'.display') }}</option>
                        @endforeach
                    </select>
                    <button type="button" data-payment-method-trigger aria-labelledby="payment-method-label" aria-haspopup="listbox" aria-expanded="false" aria-controls="payment-method-menu" class="payment-method-trigger">
                        <img data-payment-current-icon src="{{ $selectedPayment['icon'] }}" alt="">
                        <span data-payment-current-label class="payment-method-current-label">{{ $selectedPaymentMethod === 'wallet' ? __('shop.checkout.methods.wallet.display', ['amount' => '$'.number_format((float) $walletBalance, 2)]) : __('shop.checkout.methods.'.$selectedPaymentMethod.'.display') }}</span>
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" class="payment-method-chevron" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 7.5 5 5 5-5"/></svg>
                    </button>
                    <div id="payment-method-menu" data-payment-method-menu role="listbox" aria-labelledby="payment-method-label" class="payment-method-menu" hidden>
                        @foreach ($paymentMethods as $value => $paymentMethod)
                            <button type="button" data-payment-method-option data-payment-value="{{ $value }}" data-payment-icon="{{ $paymentMethod['icon'] }}" data-payment-display="{{ $value === 'wallet' ? __('shop.checkout.methods.wallet.display', ['amount' => '$'.number_format((float) $walletBalance, 2)]) : __('shop.checkout.methods.'.$value.'.display') }}" role="option" aria-selected="{{ $selectedPaymentMethod === $value ? 'true' : 'false' }}" @if ($value === 'bank_transfer' && ! $khqrLimitReached) hidden @endif @disabled(($value === 'wallet' && ! $walletCanPay) || ($value === 'khqr' && $khqrLimitReached)) class="payment-method-option">
                                <img src="{{ $paymentMethod['icon'] }}" alt="">
                                <span class="payment-method-option-copy">
                                    <span class="payment-method-option-title">{{ __('shop.checkout.methods.'.$value.'.title') }}</span>
                                    <span class="payment-method-option-description">{{ $value === 'wallet' ? __('shop.checkout.methods.wallet.description', ['amount' => '$'.number_format((float) $walletBalance, 2)]) : __('shop.checkout.methods.'.$value.'.description') }}</span>
                                </span>
                                @if ($value === 'khqr')
                                    <span data-payment-limit-badge @if (! $khqrLimitReached) hidden @endif class="rounded-full bg-rose-100 px-2 py-1 text-[10px] font-semibold text-rose-700">{{ __('shop.checkout.daily_limit_reached') }}</span>
                                @endif
                                <span data-payment-check @if ($selectedPaymentMethod !== $value) hidden @endif class="payment-method-check" aria-hidden="true">✓</span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <div data-payment-panel="khqr" data-khqr-payment data-exchange-rate="{{ $exchangeRate }}" data-checkout-currency="{{ $checkoutCurrency }}" data-generate-url="{{ route('checkout.khqr.generate') }}" data-check-url="{{ route('checkout.khqr.check') }}" aria-hidden="{{ $selectedPaymentMethod === 'khqr' ? 'false' : 'true' }}" @if ($selectedPaymentMethod !== 'khqr') hidden inert @endif class="checkout-payment-panel{{ $selectedPaymentMethod === 'khqr' ? ' is-visible' : '' }}">
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ __('shop.checkout.khqr') }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ __('shop.checkout.scan_bank_app') }}</p>
                        </div>
                        <button type="button" data-khqr-open class="rounded-full bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">{{ __('shop.checkout.show_khqr') }}</button>
                    </div>
                </div>
                @if ($khqrLimitReached)
                    <div data-payment-panel="bank_transfer" aria-hidden="{{ $selectedPaymentMethod === 'bank_transfer' ? 'false' : 'true' }}" @if ($selectedPaymentMethod !== 'bank_transfer') hidden inert @endif class="checkout-payment-panel{{ $selectedPaymentMethod === 'bank_transfer' ? ' is-visible' : '' }}">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm">
                            <p class="font-semibold text-slate-800">{{ __('shop.checkout.bank_transfer_details') }}</p>
                            <dl class="mt-3 grid gap-2 text-slate-600">
                                <div class="flex justify-between gap-3"><dt>{{ __('shop.checkout.bank') }}</dt><dd class="text-right font-medium text-slate-800">{{ $bankTransferBankName ?: __('shop.checkout.bank_details_unavailable') }}</dd></div>
                                @if ($bankTransferAccountName)
                                    <div class="flex justify-between gap-3"><dt>{{ __('shop.checkout.account_name') }}</dt><dd class="text-right font-medium text-slate-800">{{ $bankTransferAccountName }}</dd></div>
                                @endif
                                @if ($bankTransferAccountNumber)
                                    <div class="flex justify-between gap-3"><dt>{{ __('shop.checkout.account_number') }}</dt><dd class="text-right font-medium text-slate-800">{{ $bankTransferAccountNumber }}</dd></div>
                                @endif
                            </dl>
                        </div>
                    </div>
                @endif
                <div data-payment-panel="slip" aria-hidden="{{ in_array($selectedPaymentMethod, ['khqr', 'bank_transfer'], true) ? 'false' : 'true' }}" @if (! in_array($selectedPaymentMethod, ['khqr', 'bank_transfer'], true)) hidden inert @endif class="checkout-payment-panel{{ in_array($selectedPaymentMethod, ['khqr', 'bank_transfer'], true) ? ' is-visible' : '' }}">
                    <label class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700"><span data-payment-slip-label>{{ $selectedPaymentMethod === 'bank_transfer' ? __('shop.checkout.payment_slip_required') : __('shop.checkout.payment_slip_optional') }}</span>
                        <input type="file" name="payment_slip" data-payment-slip accept="image/*" @disabled(! in_array($selectedPaymentMethod, ['khqr', 'bank_transfer'], true)) @required($selectedPaymentMethod === 'bank_transfer') class="max-w-full rounded-lg border border-slate-200 bg-white p-2 text-xs">
                    </label>
                </div>
            </section>
        </div>
        <aside class="h-fit rounded-2xl bg-slate-50 p-6 sm:p-8">
            <h2 class="text-xl font-semibold">{{ __('shop.checkout.your_order') }}</h2>
            <div class="mt-5 divide-y divide-slate-200">
                @foreach ($lines as $line)                <div class="flex justify-between gap-4 py-3 text-sm"><span>{{ $line['product']->name }} × {{ $line['quantity'] }}<span class="block text-xs text-slate-500">{{ $line['variant']?->size }} {{ $line['variant']?->color }}</span></span><span>{{ \App\Support\CurrencyFormatter::render($line['total']) }}</span></div>@endforeach
            </div>
            <div data-coupon-controls class="mt-6 rounded-xl border border-slate-200 bg-white p-4">
                <label for="checkout-coupon-code" class="text-sm font-semibold">{{ __('shop.cart.coupon_code') }}</label>
                <div class="mt-2 flex gap-2">
                    <input id="checkout-coupon-code" data-coupon-input type="text" value="{{ $couponCode }}" maxlength="64" autocomplete="off" class="min-w-0 flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm uppercase">
                    <button type="button" data-apply-coupon data-url="{{ route('cart.coupon.apply') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ __('shop.cart.apply') }}</button>
                </div>
                <button type="button" data-remove-coupon data-url="{{ route('cart.coupon.remove') }}" class="{{ $couponCode ? '' : 'hidden' }} mt-2 text-xs font-semibold text-rose-600">{{ __('shop.checkout.remove_coupon') }}</button>
            </div>
            <div class="mt-4 grid gap-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">{{ __('shop.checkout.subtotal') }}</span><span data-checkout-subtotal>{{ \App\Support\CurrencyFormatter::render($subtotal) }}</span></div>
                <div data-coupon-row class="{{ $discountAmount > 0 ? '' : 'hidden' }} flex justify-between text-emerald-700"><span data-coupon-label>{{ __('shop.cart.coupon') }}{{ $couponCode ? ' ('.$couponCode.')' : '' }}</span><span data-coupon-discount>{{ \App\Support\CurrencyFormatter::render($discountAmount) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">{{ __('shop.checkout.tax') }} ({{ number_format($taxRate, 2) }}%)</span><span data-checkout-tax data-tax-rate="{{ $taxRate }}">{{ \App\Support\CurrencyFormatter::render($tax) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">{{ __('shop.checkout.delivery_fee') }}</span><span class="flex items-center gap-2"><span data-delivery-value data-checkout-delivery class="{{ $freeDelivery ? 'hidden' : '' }}">{{ \App\Support\CurrencyFormatter::render($deliveryFee) }}</span><span data-free-delivery-badge class="{{ $freeDelivery ? '' : 'hidden' }} font-semibold text-emerald-700">{{ __('shop.checkout.free') }}</span></span></div>
                <p data-delivery-estimated-text class="text-xs text-slate-500">{{ $deliveryEstimatedText }}</p>
                @php($freeDeliveryNoticeParts = explode('__AMOUNT__', __('shop.checkout.more_for_free_delivery', ['amount' => '__AMOUNT__']), 2))
                <p data-free-delivery-notice class="{{ $remainingForFreeDelivery === null ? 'hidden' : '' }} text-xs text-emerald-700">{{ $freeDeliveryNoticeParts[0] }}<span data-free-delivery-remaining>{{ \App\Support\CurrencyFormatter::render($remainingForFreeDelivery ?? 0) }}</span>{{ $freeDeliveryNoticeParts[1] }}</p>
                <div class="flex justify-between border-t border-slate-200 pt-4 text-base font-bold"><span>{{ __('shop.checkout.amount_to_pay') }}</span><span data-checkout-grand-total data-delivery-fee="{{ $deliveryFee }}">{{ \App\Support\CurrencyFormatter::render($total) }}</span></div>
            </div>
            <button class="mt-7 w-full rounded-full bg-orange-500 px-5 py-4 font-bold text-white hover:bg-orange-600">{{ __('shop.checkout.place_order') }}</button>
        </aside>
    </form>
    <div data-khqr-modal class="khqr-modal" hidden aria-hidden="true">
        <div data-khqr-backdrop class="khqr-modal-backdrop"></div>
        <section class="khqr-modal-dialog" role="dialog" aria-modal="true" aria-label="{{ __('shop.checkout.khqr') }}" aria-describedby="khqr-payment-status">
            <header class="khqr-modal-topbar">
                <button type="button" data-khqr-close class="khqr-modal-close" aria-label="{{ __('shop.checkout.close_payment') }}">×</button>
            </header>
            <div class="khqr-card">
                <header class="khqr-card-header">
                    <img src="{{ asset('img/khqr.png') }}" alt="KHQR">
                </header>
                <div class="khqr-merchant-section">
                    <h3 data-khqr-merchant-name class="khqr-merchant-name">{{ config('services.bakong.merchant_name', $storeName) }}</h3>
                    <p class="mt-1 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                        <span data-khqr-usd class="khqr-amount">${{ number_format($total, 2) }}</span>
                        <span data-khqr-khr class="khqr-amount-khr">៛{{ number_format(round($total * $exchangeRate), 0) }}</span>
                    </p>
                </div>
                <div class="khqr-card-divider"></div>
                <div class="khqr-qr-section">
                    <div class="khqr-qr-wrap" aria-label="{{ __('shop.checkout.scannable_payment_code') }}">
                        <div id="khqr-code" class="khqr-qr-code" data-khqr-code></div>
                        <img src="{{ asset('img/bakong.png') }}" class="khqr-emblem" alt="Bakong">
                    </div>
                </div>
                <div class="khqr-card-controls">
                    <p class="khqr-countdown-pill">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="10" cy="10" r="7.5"/><path stroke-linecap="round" d="M10 5.5V10l3 1.8"/></svg>
                        <strong data-khqr-countdown>05:00</strong>
                    </p>
                    <div class="mt-2 min-h-5">
                        <p class="flex items-center justify-center gap-2">
                            <span data-khqr-status-indicator class="khqr-status-dot" aria-hidden="true"></span>
                            <span id="khqr-payment-status" data-khqr-status role="status" aria-live="polite">{{ __('shop.checkout.payment_qr_preparing') }}</span>
                        </p>
                        <p data-khqr-received hidden role="status" aria-live="assertive" class="font-semibold">{{ __('shop.checkout.payment_received_redirecting') }}</p>
                    </div>
                    <div class="khqr-action-row">
                        <button type="button" data-khqr-download disabled class="khqr-card-download disabled:cursor-not-allowed disabled:opacity-50">{{ __('shop.checkout.download_qr') }}</button>
                        <button type="button" data-khqr-close class="khqr-card-cancel">{{ __('shop.checkout.cancel') }}</button>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const methodSelect = document.querySelector('[data-payment-method]');
        const walletOption = methodSelect?.querySelector('[data-wallet-payment-option]');
        const paymentDropdown = document.querySelector('[data-payment-method-dropdown]');
        const paymentTrigger = document.querySelector('[data-payment-method-trigger]');
        const paymentMenu = document.querySelector('[data-payment-method-menu]');
        const paymentOptions = Array.from(document.querySelectorAll('[data-payment-method-option]'));
        const currentPaymentIcon = document.querySelector('[data-payment-current-icon]');
        const currentPaymentLabel = document.querySelector('[data-payment-current-label]');
        const panels = Array.from(document.querySelectorAll('[data-payment-panel]'));
        const slipInput = document.querySelector('[data-payment-slip]');
        const khqrPanel = document.querySelector('[data-khqr-payment]');
        const qrTarget = document.querySelector('[data-khqr-code]');
        const qrStatus = document.querySelector('[data-khqr-status]');
        const downloadButton = document.querySelector('[data-khqr-download]');
        const receivedMessage = document.querySelector('[data-khqr-received]');
        const merchantName = document.querySelector('[data-khqr-merchant-name]');
        const khqrModal = document.querySelector('[data-khqr-modal]');
        const khqrBackdrop = document.querySelector('[data-khqr-backdrop]');
        const khqrOpenButton = document.querySelector('[data-khqr-open]');
        const khqrCloseButtons = document.querySelectorAll('[data-khqr-close]');
        const statusIndicator = document.querySelector('[data-khqr-status-indicator]');
        const checkoutForm = document.querySelector('[data-checkout-form]');
        const md5Input = document.querySelector('[data-khqr-md5]');
        const khqrPaidInput = document.querySelector('#khqr_paid');
        const countdown = document.querySelector('[data-khqr-countdown]');
        const slipLabel = document.querySelector('[data-payment-slip-label]');
        const paymentMethodInput = document.querySelector('#payment_method');
        let khqrLimitReached = checkoutForm?.dataset.khqrLimitReached === 'true';
        const panelTimers = new WeakMap();
        const bankTransferValue = 'bank_' + 'transfer';
        let generationId = 0;
        let generationController = null;
        let pollingTimer = null;
        let countdownTimer = null;
        let pollingInProgress = false;
        let paymentConfirmed = false;
        let orderSubmissionInProgress = false;
        let modalOpen = false;
        let modalCloseTimer = null;
        let modalReturnFocus = null;
        let activeMd5 = null;
        let qrExpiresAt = null;
        let qrReady = false;

        if (!methodSelect) {
            return;
        }

        const closePaymentMenu = (restoreFocus = false) => {
            paymentMenu.hidden = true;
            paymentTrigger.setAttribute('aria-expanded', 'false');
            if (restoreFocus) {
                paymentTrigger.focus();
            }
        };
        const ensureBankTransferOption = () => {
            if (methodSelect.querySelector(`option[value="${bankTransferValue}"]`)) {
                return;
            }

            const selectOption = document.createElement('option');
            selectOption.value = bankTransferValue;
            selectOption.textContent = @js(__('shop.checkout.bank_transfer'));
            methodSelect.append(selectOption);

            const dropdownOption = document.createElement('button');
            dropdownOption.type = 'button';
            dropdownOption.dataset.paymentMethodOption = '';
            dropdownOption.dataset.paymentValue = bankTransferValue;
            dropdownOption.dataset.paymentIcon = paymentOptions.find((option) => option.dataset.paymentValue === 'cod')?.dataset.paymentIcon ?? '';
            dropdownOption.dataset.paymentDisplay = @js(__('shop.checkout.methods.bank_transfer.display'));
            dropdownOption.setAttribute('role', 'option');
            dropdownOption.setAttribute('aria-selected', 'false');
            dropdownOption.className = 'payment-method-option';

            const icon = document.createElement('img');
            icon.src = dropdownOption.dataset.paymentIcon;
            icon.alt = '';
            dropdownOption.append(icon);

            const copy = document.createElement('span');
            copy.className = 'payment-method-option-copy';
            const title = document.createElement('span');
            title.className = 'payment-method-option-title';
            title.textContent = @js(__('shop.checkout.methods.bank_transfer.title'));
            const description = document.createElement('span');
            description.className = 'payment-method-option-description';
            description.textContent = @js(__('shop.checkout.methods.bank_transfer.description'));
            copy.append(title, description);
            dropdownOption.append(copy);

            const check = document.createElement('span');
            check.dataset.paymentCheck = '';
            check.className = 'payment-method-check';
            check.setAttribute('aria-hidden', 'true');
            check.textContent = '✓';
            check.hidden = true;
            dropdownOption.append(check);
            dropdownOption.addEventListener('click', () => {
                if (dropdownOption.disabled) {
                    return;
                }

                methodSelect.value = bankTransferValue;
                methodSelect.dispatchEvent(new Event('change', { bubbles: true }));
                closePaymentMenu();
            });
            paymentMenu.append(dropdownOption);
            paymentOptions.push(dropdownOption);

            const panel = document.createElement('div');
            panel.dataset.paymentPanel = bankTransferValue;
            panel.setAttribute('aria-hidden', 'true');
            panel.hidden = true;
            panel.inert = true;
            panel.className = 'checkout-payment-panel';

            const details = document.createElement('div');
            details.className = 'rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm';
            const heading = document.createElement('p');
            heading.className = 'font-semibold text-slate-800';
            heading.textContent = @js(__('shop.checkout.transfer_to_bank'));
            const list = document.createElement('dl');
            list.className = 'mt-3 grid gap-2 text-slate-600';
            const bankDetails = [
                [@js(__('shop.checkout.bank')), checkoutForm.dataset.bankTransferBankName || @js(__('shop.checkout.bank_details_unavailable'))],
                [@js(__('shop.checkout.account_name')), checkoutForm.dataset.bankTransferAccountName],
                [@js(__('shop.checkout.account_number')), checkoutForm.dataset.bankTransferAccountNumber],
            ];
            bankDetails.forEach(([label, value]) => {
                if (!value) {
                    return;
                }

                const row = document.createElement('div');
                row.className = 'flex justify-between gap-3';
                const term = document.createElement('dt');
                term.textContent = label;
                const detail = document.createElement('dd');
                detail.className = 'text-right font-medium text-slate-800';
                detail.textContent = value;
                row.append(term, detail);
                list.append(row);
            });
            details.append(heading, list);
            panel.append(details);
            document.querySelector('[data-payment-panel="slip"]').before(panel);
            panels.push(panel);
        };
        const switchToBankTransfer = () => {
            if (khqrLimitReached) {
                return;
            }

            khqrLimitReached = true;
            ensureBankTransferOption();
            const khqrSelectOption = methodSelect.querySelector('option[value="khqr"]');
            const bankTransferSelectOption = methodSelect.querySelector(`option[value="${bankTransferValue}"]`);
            const khqrDropdownOption = paymentOptions.find((option) => option.dataset.paymentValue === 'khqr');
            const bankTransferDropdownOption = paymentOptions.find((option) => option.dataset.paymentValue === bankTransferValue);

            if (khqrSelectOption) {
                khqrSelectOption.disabled = true;
            }
            if (khqrDropdownOption) {
                khqrDropdownOption.disabled = true;
                const limitBadge = khqrDropdownOption.querySelector('[data-payment-limit-badge]');
                if (limitBadge) {
                    limitBadge.hidden = false;
                }
            }
            if (bankTransferSelectOption) {
                bankTransferSelectOption.hidden = false;
                bankTransferSelectOption.disabled = false;
            }
            if (bankTransferDropdownOption) {
                bankTransferDropdownOption.hidden = false;
                bankTransferDropdownOption.disabled = false;
            }

            stopKhqr();
            closePaymentMenu();
            methodSelect.value = bankTransferValue;
            methodSelect.dispatchEvent(new Event('change', { bubbles: true }));
        };
        const syncPaymentDropdown = () => {
            if (paymentMethodInput) {
                paymentMethodInput.value = methodSelect.value;
            }

            const selectedOption = paymentOptions.find((option) => option.dataset.paymentValue === methodSelect.value);
            if (!selectedOption) {
                return;
            }

            currentPaymentIcon.src = selectedOption.dataset.paymentIcon;
            currentPaymentLabel.textContent = selectedOption.dataset.paymentDisplay;
            paymentOptions.forEach((option) => {
                const isSelected = option === selectedOption;
                option.setAttribute('aria-selected', String(isSelected));
                option.querySelector('[data-payment-check]').hidden = !isSelected;
                if (option.dataset.paymentValue === 'wallet' && walletOption) {
                    option.disabled = walletOption.disabled;
                }
            });
        };
        paymentTrigger.addEventListener('click', () => {
            const isOpening = paymentMenu.hidden;
            paymentMenu.hidden = !isOpening;
            paymentTrigger.setAttribute('aria-expanded', String(isOpening));
        });
        paymentOptions.forEach((option) => {
            option.addEventListener('click', () => {
                if (option.disabled) {
                    return;
                }

                methodSelect.value = option.dataset.paymentValue;
                methodSelect.dispatchEvent(new Event('change', { bubbles: true }));
                closePaymentMenu();
            });
        });
        document.addEventListener('click', (event) => {
            if (!paymentDropdown.contains(event.target)) {
                closePaymentMenu();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !paymentMenu.hidden) {
                closePaymentMenu(true);
            }
        });

        const addressPicker = document.querySelector('[data-saved-address-picker]');
        const shippingNameInput = checkoutForm.elements.namedItem('shipping_name');
        const shippingPhoneInput = checkoutForm.elements.namedItem('shipping_phone');
        const shippingAddressInput = checkoutForm.elements.namedItem('shipping_address');
        const shippingLatitudeInput = checkoutForm.elements.namedItem('shipping_lat');
        const shippingLongitudeInput = checkoutForm.elements.namedItem('shipping_lng');
        const saveAddressButton = document.querySelector('[data-checkout-address-save]');
        const addressLabelInput = document.querySelector('[data-checkout-address-label]');
        const addressDefaultInput = document.querySelector('[data-checkout-address-default]');
        const mapToggle = document.querySelector('[data-checkout-map-toggle]');
        const mapPanel = document.querySelector('[data-checkout-map-panel]');
        const mapStatus = document.querySelector('[data-checkout-map-status]');
        const mapSearchInput = document.querySelector('[data-checkout-map-search]');
        const mapSearchResults = document.querySelector('[data-checkout-map-results]');
        let deliveryMap = null;
        let deliveryMarker = null;
        let mapSearchTimer = null;
        let mapSearchController = null;
        let reverseRequestId = 0;

        const lookupLocation = async (url, signal) => {
            const response = await fetch(url, {
                signal,
                headers: { Accept: 'application/json', 'Accept-Language': @js(app()->getLocale()) },
            });
            if (!response.ok) {
                throw new Error(@js(__('shop.addresses.lookup_unavailable')));
            }

            return response.json();
        };
        const reverseDeliveryLocation = async (latitude, longitude) => {
            const currentRequestId = ++reverseRequestId;
            mapStatus.textContent = @js(__('shop.checkout.finding_address'));
            try {
                const result = await lookupLocation(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(latitude)}&lon=${encodeURIComponent(longitude)}`);
                if (currentRequestId === reverseRequestId && result.display_name) {
                    shippingAddressInput.value = result.display_name;
                    mapStatus.textContent = @js(__('shop.checkout.location_selected'));
                }
            } catch (error) {
                if (currentRequestId === reverseRequestId) {
                    mapStatus.textContent = error.message;
                }
            }
        };
        const setDeliveryLocation = (latitude, longitude, reverse = true) => {
            shippingLatitudeInput.value = String(latitude);
            shippingLongitudeInput.value = String(longitude);
            if (deliveryMap && window.L) {
                const point = [latitude, longitude];
                deliveryMap.setView(point, Math.max(deliveryMap.getZoom(), 15));
                if (!deliveryMarker) {
                    deliveryMarker = window.L.marker(point, { draggable: true }).addTo(deliveryMap);
                    deliveryMarker.on('dragend', () => {
                        const position = deliveryMarker.getLatLng();
                        setDeliveryLocation(position.lat, position.lng);
                    });
                } else {
                    deliveryMarker.setLatLng(point);
                }
            }
            if (reverse) {
                reverseDeliveryLocation(latitude, longitude);
            }
        };
        const clearDeliveryMarker = () => {
            if (!deliveryMap) {
                return;
            }
            if (deliveryMarker) {
                deliveryMap.removeLayer(deliveryMarker);
                deliveryMarker = null;
            }
            deliveryMap.setView([11.5564, 104.9282], 13);
        };
        const initializeDeliveryMap = () => {
            if (deliveryMap || !window.L) {
                if (!window.L) {
                    mapStatus.textContent = @js(__('shop.checkout.map_load_fallback'));
                }
                return;
            }

            const hasCoordinates = shippingLatitudeInput.value !== '' && shippingLongitudeInput.value !== '';
            const latitude = hasCoordinates ? Number(shippingLatitudeInput.value) : 11.5564;
            const longitude = hasCoordinates ? Number(shippingLongitudeInput.value) : 104.9282;
            deliveryMap = window.L.map('checkout-address-map').setView([latitude, longitude], hasCoordinates ? 15 : 13);
            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(deliveryMap);
            deliveryMap.on('click', (event) => setDeliveryLocation(event.latlng.lat, event.latlng.lng));
            setDeliveryLocation(latitude, longitude, !hasCoordinates);
        };

        addressPicker?.addEventListener('change', () => {
            const option = addressPicker.selectedOptions[0];
            if (!option?.value) {
                shippingNameInput.value = addressPicker.dataset.profileName ?? '';
                shippingPhoneInput.value = addressPicker.dataset.profilePhone ?? '';
                shippingAddressInput.value = addressPicker.dataset.profileAddress ?? '';
                shippingLatitudeInput.value = '';
                shippingLongitudeInput.value = '';
                clearDeliveryMarker();
                return;
            }
            shippingNameInput.value = option.dataset.recipientName ?? '';
            shippingPhoneInput.value = option.dataset.phone ?? '';
            shippingAddressInput.value = option.dataset.address ?? '';
            shippingLatitudeInput.value = option.dataset.latitude ?? '';
            shippingLongitudeInput.value = option.dataset.longitude ?? '';
            if (deliveryMap) {
                const hasCoordinates = shippingLatitudeInput.value !== '' && shippingLongitudeInput.value !== '';
                if (hasCoordinates) {
                    setDeliveryLocation(Number(shippingLatitudeInput.value), Number(shippingLongitudeInput.value), false);
                } else {
                    clearDeliveryMarker();
                }
            }
        });
        saveAddressButton.addEventListener('click', async () => {
            const requiredInputs = [shippingNameInput, shippingPhoneInput, shippingAddressInput, addressLabelInput];
            const firstInvalidInput = requiredInputs.find((input) => !input.value.trim());
            if (firstInvalidInput) {
                firstInvalidInput.focus();
                window.AppAjax.showToast(@js(__('shop.checkout.complete_address_fields_to_save')), 'error');
                return;
            }

            saveAddressButton.disabled = true;
            try {
                const result = await window.AppAjax.request(saveAddressButton.dataset.url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        label: addressLabelInput.value.trim(),
                        recipient_name: shippingNameInput.value.trim(),
                        phone: shippingPhoneInput.value.trim(),
                        address_line: shippingAddressInput.value.trim(),
                        latitude: shippingLatitudeInput.value || null,
                        longitude: shippingLongitudeInput.value || null,
                        is_default: addressDefaultInput.checked,
                    }),
                });
                if (addressPicker) {
                    addressPicker.replaceChildren(new Option(@js(__('shop.checkout.different_address')), ''));
                    result.addresses.forEach((address) => {
                        const option = new Option(
                            `${address.label}${address.is_default ? ' · '+@js(__('shop.checkout.default_address')) : ''} — ${address.recipient_name}${address.province_city ? ', '+address.province_city : ''}`,
                            String(address.id),
                        );
                        option.dataset.recipientName = address.recipient_name;
                        option.dataset.phone = address.phone;
                        option.dataset.address = [address.address_line, address.district_khan, address.province_city].filter(Boolean).join(', ');
                        option.dataset.latitude = address.latitude ?? '';
                        option.dataset.longitude = address.longitude ?? '';
                        addressPicker.append(option);
                    });
                    addressPicker.value = String(result.saved_address_id);
                    addressPicker.dispatchEvent(new Event('change', { bubbles: true }));
                }
                window.AppAjax.showToast(result.message);
            } catch (error) {
                window.AppAjax.showToast(error.message, 'error');
            } finally {
                saveAddressButton.disabled = false;
            }
        });
        mapToggle.addEventListener('click', () => {
            const shouldOpen = mapPanel.hidden;
            mapPanel.hidden = !shouldOpen;
            mapToggle.setAttribute('aria-expanded', String(shouldOpen));
            mapToggle.textContent = shouldOpen ? @js(__('shop.checkout.hide_map')) : @js(__('shop.checkout.pick_on_map'));
            if (shouldOpen) {
                initializeDeliveryMap();
                if (deliveryMap) {
                    const hasCoordinates = shippingLatitudeInput.value !== '' && shippingLongitudeInput.value !== '';
                    setDeliveryLocation(
                        hasCoordinates ? Number(shippingLatitudeInput.value) : 11.5564,
                        hasCoordinates ? Number(shippingLongitudeInput.value) : 104.9282,
                        !hasCoordinates,
                    );
                    window.requestAnimationFrame(() => deliveryMap.invalidateSize());
                }
            }
        });
        mapSearchInput.addEventListener('input', () => {
            window.clearTimeout(mapSearchTimer);
            mapSearchController?.abort();
            mapSearchResults.replaceChildren();
            const query = mapSearchInput.value.trim();
            if (query.length < 3) {
                return;
            }
            mapSearchTimer = window.setTimeout(async () => {
                mapSearchController = new AbortController();
                try {
                    const results = await lookupLocation(`https://nominatim.openstreetmap.org/search?format=jsonv2&addressdetails=1&limit=5&countrycodes=kh&q=${encodeURIComponent(query)}`, mapSearchController.signal);
                    mapSearchResults.replaceChildren();
                    results.forEach((result) => {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'rounded-lg px-3 py-2 text-left text-xs text-slate-700 hover:bg-slate-100';
                        item.textContent = result.display_name;
                        item.addEventListener('click', () => {
                            setDeliveryLocation(Number(result.lat), Number(result.lon), false);
                            shippingAddressInput.value = result.display_name;
                            mapStatus.textContent = @js(__('shop.checkout.location_selected'));
                            mapSearchResults.replaceChildren();
                        });
                        mapSearchResults.append(item);
                    });
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        mapStatus.textContent = error.message;
                    }
                }
            }, 1000);
        });
        document.querySelector('[data-checkout-map-gps]').addEventListener('click', () => {
            if (!navigator.geolocation) {
                mapStatus.textContent = @js(__('shop.checkout.browser_location_unavailable'));
                return;
            }
            mapStatus.textContent = @js(__('shop.checkout.finding_current_location'));
            navigator.geolocation.getCurrentPosition(
                (position) => setDeliveryLocation(position.coords.latitude, position.coords.longitude),
                (error) => {
                    mapStatus.textContent = error.code === error.PERMISSION_DENIED
                        ? @js(__('shop.addresses.location_permission_denied'))
                        : @js(__('shop.addresses.location_failed'));
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 },
            );
        });

        const setPanelVisibility = (panel, visible) => {
            window.clearTimeout(panelTimers.get(panel));
            if (visible) {
                panel.hidden = false;
                panel.inert = false;
                panel.setAttribute('aria-hidden', 'false');
                window.requestAnimationFrame(() => panel.classList.add('is-visible'));
                return;
            }

            panel.classList.remove('is-visible');
            panel.inert = true;
            panel.setAttribute('aria-hidden', 'true');
            panelTimers.set(panel, window.setTimeout(() => {
                if (!panel.classList.contains('is-visible')) {
                    panel.hidden = true;
                }
            }, 300));
        };

        const updatePaymentPanels = () => {
            const method = methodSelect.value;
            panels.forEach((panel) => {
                const visible = panel.dataset.paymentPanel === 'slip'
                    ? method === 'khqr' || method === bankTransferValue
                    : panel.dataset.paymentPanel === method;
                setPanelVisibility(panel, visible);
            });
            if (slipInput) {
                slipInput.required = method === bankTransferValue;
                slipInput.disabled = method !== 'khqr' && method !== bankTransferValue;
                if (slipLabel) {
                    slipLabel.textContent = method === bankTransferValue
                        ? @js(__('shop.checkout.payment_slip_required'))
                        : @js(__('shop.checkout.payment_slip_optional'));
                }
            }
        };
        const updateWalletAvailability = (grandTotal) => {
            if (!walletOption || !Number.isFinite(Number(grandTotal))) {
                return;
            }

            const isAvailable = Number(walletOption.dataset.walletBalance) >= Number(grandTotal);
            walletOption.disabled = !isAvailable;
            syncPaymentDropdown();
            if (!isAvailable && methodSelect.value === 'wallet') {
                methodSelect.value = 'cod';
                updatePaymentPanels();
                stopKhqr();
                syncPaymentDropdown();
                window.AppAjax?.showToast(@js(__('shop.checkout.wallet_balance_insufficient')), 'error');
            }
        };

        const stopTimers = () => {
            window.clearInterval(pollingTimer);
            window.clearInterval(countdownTimer);
            pollingTimer = null;
            countdownTimer = null;
            pollingInProgress = false;
        };
        const pauseKhqrSession = () => {
            generationId += 1;
            generationController?.abort();
            generationController = null;
            stopTimers();
        };
        const closeKhqrModal = (restoreFocus = true) => {
            if (!modalOpen) {
                pauseKhqrSession();
                return;
            }

            modalOpen = false;
            pauseKhqrSession();
            if (khqrModal) {
                khqrModal.classList.remove('is-open');
                khqrModal.setAttribute('aria-hidden', 'true');
            }
            document.body.classList.remove('khqr-modal-open');
            window.clearTimeout(modalCloseTimer);
            modalCloseTimer = window.setTimeout(() => {
                if (!modalOpen && khqrModal) {
                    khqrModal.hidden = true;
                }
            }, 200);
            if (restoreFocus && modalReturnFocus instanceof HTMLElement && modalReturnFocus.isConnected) {
                modalReturnFocus.focus();
            }
        };
        const openKhqrModal = () => {
            if (!khqrModal || methodSelect.value !== 'khqr' || paymentConfirmed) {
                return;
            }

            if (!modalOpen) {
                modalReturnFocus = document.activeElement instanceof HTMLElement
                    ? document.activeElement
                    : khqrOpenButton;
                window.clearTimeout(modalCloseTimer);
                khqrModal.hidden = false;
                khqrModal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('khqr-modal-open');
                modalOpen = true;
                window.requestAnimationFrame(() => {
                    if (modalOpen) {
                        khqrModal.classList.add('is-open');
                        khqrCloseButtons[0]?.focus();
                    }
                });
            }
            resumeKhqrSession();
        };
        const stopKhqr = () => {
            if (modalOpen) {
                closeKhqrModal(false);
            } else {
                pauseKhqrSession();
            }
            window.clearTimeout(modalCloseTimer);
            if (khqrModal) {
                khqrModal.classList.remove('is-open');
                khqrModal.hidden = true;
                khqrModal.setAttribute('aria-hidden', 'true');
            }
            document.body.classList.remove('khqr-modal-open');
            activeMd5 = null;
            qrExpiresAt = null;
            qrReady = false;
            if (md5Input) {
                md5Input.value = '';
            }
            if (khqrPaidInput) {
                khqrPaidInput.value = '0';
            }
            qrTarget?.replaceChildren();
            if (downloadButton) {
                downloadButton.disabled = true;
            }
        };
        const invalidateKhqr = () => {
            pauseKhqrSession();
            activeMd5 = null;
            qrExpiresAt = null;
            qrReady = false;
            if (md5Input) {
                md5Input.value = '';
            }
            qrTarget?.replaceChildren();
            if (downloadButton) {
                downloadButton.disabled = true;
            }
            if (receivedMessage) {
                receivedMessage.hidden = true;
            }
        };
        const focusInvalidField = (fieldName) => {
            const control = checkoutForm.elements.namedItem(fieldName);
            const input = control instanceof HTMLElement
                ? control
                : control instanceof RadioNodeList
                    ? control[0]
                    : null;
            if (!(input instanceof HTMLElement)) {
                return;
            }

            input.classList.add('checkout-validation-error');
            input.setAttribute('aria-invalid', 'true');
            input.focus();
            input.scrollIntoView({ behavior: 'smooth', block: 'center' });
        };
        checkoutForm.querySelectorAll('[name="shipping_name"], [name="shipping_phone"], [name="shipping_address"]').forEach((input) => {
            input.addEventListener('input', () => {
                input.classList.remove('checkout-validation-error');
                input.removeAttribute('aria-invalid');
            });
        });
        const finalizePaidOrder = async (md5) => {
            if (orderSubmissionInProgress) {
                return;
            }

            orderSubmissionInProgress = true;
            stopTimers();
            if (methodSelect) {
                methodSelect.value = 'khqr';
            }
            if (paymentMethodInput) {
                paymentMethodInput.value = 'khqr';
            }
            if (md5Input) {
                md5Input.value = md5;
            }
            if (khqrPaidInput) {
                khqrPaidInput.value = '1';
            }
            if (slipInput) {
                slipInput.required = false;
            }
            if (receivedMessage) {
                receivedMessage.textContent = @js(__('shop.checkout.payment_received_redirecting'));
                receivedMessage.hidden = false;
            }
            if (statusIndicator) {
                statusIndicator.hidden = true;
            }
            if (qrStatus) {
                qrStatus.textContent = '';
            }
            const submitButtons = checkoutForm
                ? Array.from(checkoutForm.querySelectorAll('button:not([type]), button[type="submit"], input[type="submit"]'))
                : [];
            submitButtons.forEach((button) => {
                button.disabled = true;
            });

            try {
                if (!checkoutForm) {
                    throw new Error(@js(__('shop.checkout.checkout_form_unavailable')));
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                if (!csrfToken) {
                    throw new Error(@js(__('shop.checkout.security_token_unavailable')));
                }

                const response = await fetch(checkoutForm.action, {
                    method: 'POST',
                    body: new FormData(checkoutForm),
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });
                if (response.redirected && response.url) {
                    window.location.href = response.url;
                    return;
                }

                const responseBody = await response.text();
                let result = null;
                try {
                    result = JSON.parse(responseBody);
                } catch {
                    result = null;
                }

                if (!response.ok) {
                    const validationErrors = result?.errors ?? {};
                    if (response.status === 422) {
                        const firstInvalidField = Object.keys(validationErrors)[0];
                        if (firstInvalidField) {
                            focusInvalidField(firstInvalidField);
                        }
                    }
                    const validationMessage = Object.values(validationErrors)
                        .flat()
                        .find((message) => typeof message === 'string' && message.length > 0);
                    throw new Error(validationMessage ?? result?.message ?? @js(__('shop.checkout.order_finalize_failed')));
                }
                if (typeof result?.redirect_url === 'string' && result.redirect_url !== '') {
                    window.location.href = result.redirect_url;
                    return;
                }

                throw new Error(result?.message ?? @js(__('shop.checkout.success_page_failed')));
            } catch (error) {
                orderSubmissionInProgress = false;
                const errorMessage = error instanceof Error ? error.message : String(error);
                console.error(errorMessage);
                submitButtons.forEach((button) => {
                    button.disabled = false;
                });
                if (md5Input) {
                    md5Input.value = md5;
                }
                if (khqrPaidInput) {
                    khqrPaidInput.value = '1';
                }
                if (receivedMessage) {
                    receivedMessage.textContent = @js(__('shop.checkout.payment_needs_attention'));
                }
                if (qrStatus) {
                    qrStatus.textContent = errorMessage;
                }
                window.AppAjax?.showToast(errorMessage, 'error');
            }
        };
        const pollPayment = async (md5, currentGeneration) => {
            if (pollingInProgress || currentGeneration !== generationId || methodSelect.value !== 'khqr' || !modalOpen) {
                return;
            }

            pollingInProgress = true;
            try {
                const payload = await window.AppAjax.request(khqrPanel.dataset.checkUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        md5,
                        transaction_id: checkoutForm.elements.namedItem('transaction_id').value,
                    }),
                });
                if (currentGeneration !== generationId || methodSelect.value !== 'khqr' || !modalOpen) {
                    return;
                }
                if (payload.limit_reached === true) {
                    switchToBankTransfer();
                    window.AppAjax?.showToast(@js(__('shop.checkout.khqr_limit_message')), 'error');
                    return;
                }
                if (payload.paid === true) {
                    window.AppAjax?.showToast(@js(__('shop.checkout.khqr_verified')));
                    window.clearInterval(pollingTimer);
                    pollingTimer = null;
                    stopTimers();
                    paymentConfirmed = true;
                    const currentMd5 = payload.md5 || md5;
                    await finalizePaidOrder(currentMd5);
                    return;
                }
                if (qrStatus) {
                    qrStatus.textContent = @js(__('shop.checkout.waiting_confirmation'));
                }
            } catch (error) {
                if (error.name !== 'AbortError' && currentGeneration === generationId) {
                    if (qrStatus) {
                        qrStatus.textContent = error.message;
                    }
                }
            } finally {
                if (currentGeneration === generationId) {
                    pollingInProgress = false;
                }
            }
        };
        const startKhqrTimers = () => {
            if (!activeMd5 || !qrExpiresAt || !modalOpen) {
                return;
            }

            stopTimers();
            const currentGeneration = generationId;
            const updateCountdown = () => {
                const secondsLeft = Math.max(0, Math.ceil((qrExpiresAt * 1000 - Date.now()) / 1000));
                if (countdown) {
                    countdown.textContent = `${String(Math.floor(secondsLeft / 60)).padStart(2, '0')}:${String(secondsLeft % 60).padStart(2, '0')}`;
                }
                if (secondsLeft === 0) {
                    stopTimers();
                    qrReady = false;
                    activeMd5 = null;
                    qrExpiresAt = null;
                    if (md5Input) {
                        md5Input.value = '';
                    }
                    if (downloadButton) {
                        downloadButton.disabled = true;
                    }
                    if (qrStatus) {
                        qrStatus.textContent = @js(__('shop.checkout.payment_qr_expired'));
                    }
                }
            };

            updateCountdown();
            if (!qrReady) {
                return;
            }
            countdownTimer = window.setInterval(updateCountdown, 1000);
            pollingTimer = window.setInterval(() => pollPayment(activeMd5, currentGeneration), 3000);
            pollPayment(activeMd5, currentGeneration);
        };
        const resumeKhqrSession = () => {
            if (!modalOpen || methodSelect.value !== 'khqr' || paymentConfirmed) {
                return;
            }

            if (qrReady && activeMd5 && qrExpiresAt !== null && qrExpiresAt * 1000 > Date.now()) {
                startKhqrTimers();
                return;
            }

            generateKhqr();
        };
        const generateKhqr = async () => {
            if (!khqrPanel || !qrTarget || methodSelect.value !== 'khqr' || !modalOpen) {
                return;
            }

            stopTimers();
            generationController?.abort();
            generationController = new AbortController();
            const currentGeneration = ++generationId;
            qrTarget.replaceChildren();
            if (downloadButton) {
                downloadButton.disabled = true;
            }
            if (receivedMessage) {
                receivedMessage.hidden = true;
            }
            if (statusIndicator) {
                statusIndicator.hidden = false;
            }
            activeMd5 = null;
            qrExpiresAt = null;
            qrReady = false;
            if (md5Input) {
                md5Input.value = '';
            }
            if (khqrPaidInput) {
                khqrPaidInput.value = '0';
            }
            if (qrStatus) {
                qrStatus.textContent = @js(__('shop.checkout.payment_qr_preparing'));
            }

            try {
                const payload = await window.AppAjax.request(khqrPanel.dataset.generateUrl, {
                    method: 'POST',
                    signal: generationController.signal,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        transaction_id: checkoutForm.elements.namedItem('transaction_id').value,
                    }),
                });
                if (currentGeneration !== generationId || methodSelect.value !== 'khqr') {
                    return;
                }
                if (typeof payload.qr !== 'string' || typeof payload.md5 !== 'string' || !Number.isFinite(Number(payload.expiresAt))) {
                    throw new Error(@js(__('shop.checkout.incomplete_qr_details')));
                }
                if (md5Input) {
                    md5Input.value = payload.md5;
                }
                if (!window.QRCode) {
                    throw new Error(@js(__('shop.checkout.qr_generator_unavailable')));
                }

                new window.QRCode(qrTarget, {
                    text: payload.qr,
                    width: 280,
                    height: 280,
                    colorDark: '#111827',
                    colorLight: '#ffffff',
                    correctLevel: window.QRCode.CorrectLevel.H,
                });
                if (merchantName && payload.merchantName) {
                    merchantName.textContent = payload.merchantName;
                }
                activeMd5 = payload.md5;
                qrExpiresAt = Number(payload.expiresAt);
                qrReady = true;
                if (qrStatus) {
                    qrStatus.textContent = @js(__('shop.checkout.waiting_for_payment'));
                }
                if (downloadButton) {
                    downloadButton.disabled = false;
                }
                startKhqrTimers();
            } catch (error) {
                if (error.name !== 'AbortError' && currentGeneration === generationId) {
                    if (qrStatus) {
                        qrStatus.textContent = error.message;
                    }
                }
            }
        };

        methodSelect.addEventListener('change', () => {
            if (paymentConfirmed) {
                methodSelect.value = 'khqr';
                syncPaymentDropdown();
                return;
            }
            updatePaymentPanels();
            if (methodSelect.value === 'khqr') {
                openKhqrModal();
            } else {
                stopKhqr();
            }
            syncPaymentDropdown();
        });
        khqrOpenButton?.addEventListener('click', openKhqrModal);
        khqrCloseButtons.forEach((button) => {
            button.addEventListener('click', () => closeKhqrModal());
        });
        khqrBackdrop?.addEventListener('click', () => closeKhqrModal());
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modalOpen) {
                closeKhqrModal();
            }
        });
        window.addEventListener('checkout:total-updated', (event) => {
            updateWalletAvailability(event.detail?.grandTotal);
            if (!paymentConfirmed && methodSelect.value === 'khqr') {
                if (modalOpen) {
                    generateKhqr();
                } else {
                    invalidateKhqr();
                }
            }
        });
        downloadButton?.addEventListener('click', () => {
            const canvas = qrTarget?.querySelector('canvas');
            const image = qrTarget?.querySelector('img');
            const imageUrl = canvas?.toDataURL('image/png')
                ?? (image?.src.startsWith('data:image/') ? image.src : null);
            if (!imageUrl) {
                if (qrStatus) {
                    qrStatus.textContent = @js(__('shop.checkout.qr_not_ready'));
                }
                return;
            }

            const link = document.createElement('a');
            link.href = imageUrl;
            link.download = 'khqr-payment.png';
            document.body.append(link);
            link.click();
            link.remove();
        });

        syncPaymentDropdown();
        updatePaymentPanels();
        if (methodSelect.value === 'khqr') {
            openKhqrModal();
        }
    });
</script>
@endsection
