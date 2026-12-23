@extends('frontend.layouts.master')

@section('title', __('shop.cart.title').' — Fashion')

@section('content')
@php
$viewOnlyMode = auth()->check() && auth()->user()->isStorefrontViewOnly();
@endphp
<section data-cart-page class="mx-auto max-w-[1280px] px-5 py-12 lg:px-10">
    <p class="text-xs font-bold uppercase tracking-[.25em] text-orange-600">{{ __('shop.cart.eyebrow') }}</p>
    <div class="mt-2 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-4xl font-semibold">{{ __('shop.cart.title') }}</h1>
        @if ($lines !== [])
            @if (! $viewOnlyMode)
            <form method="POST" action="{{ route('cart.clear') }}" data-ajax-cart-clear>
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm font-semibold text-rose-600 hover:text-rose-700">{{ __('shop.cart.clear_cart') }}</button>
            </form>
            @endif
        @endif
    </div>
    <div data-cart-empty class="{{ $lines === [] ? '' : 'hidden' }} mt-10 rounded-3xl bg-slate-50 p-12 text-center"><p class="text-lg font-medium">{{ __('shop.cart.empty') }}</p><a href="{{ route('catalog.index') }}" class="mt-5 inline-flex rounded-full bg-orange-500 px-6 py-3 font-semibold text-white">{{ __('shop.cart.continue_shopping') }}</a></div>
    <div data-cart-content class="{{ $lines === [] ? 'hidden' : '' }} mt-9 grid gap-10 lg:grid-cols-[1.6fr_1fr]">
        <div data-cart-lines class="divide-y divide-slate-200">
            @foreach ($lines as $line)
                <article data-cart-line="{{ $line['key'] }}" class="flex gap-4 py-5 first:pt-0">
                    <a href="{{ route('products.show', $line['product']) }}" class="h-28 w-24 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                        @php
                        $cartImage = $line['product']->image ?: ($line['product']->category?->gender === 'women' ? 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=400&q=80' : 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=400&q=80');
                        @endphp
                        <img src="{{ str_starts_with($cartImage, 'http') ? $cartImage : asset('storage/'.$cartImage) }}" alt="{{ $line['product']->name }}" class="h-full w-full object-cover">
                    </a>
                    <div class="flex flex-1 flex-wrap items-start justify-between gap-4">
                        <div><a href="{{ route('products.show', $line['product']) }}" class="font-semibold">{{ $line['product']->name }}</a><p class="mt-1 text-sm text-slate-500">{{ $line['variant'] ? $line['variant']->size.' / '.$line['variant']->color : __('shop.product.everyday_fit') }}</p><p class="mt-3 text-sm">{{ \App\Support\CurrencyFormatter::render($line['price']) }}</p></div>
                        <div class="flex items-center gap-4">
                            @if ($viewOnlyMode)
                                <span data-cart-quantity class="rounded-full border border-slate-200 px-4 py-2 text-sm">Qty {{ $line['quantity'] }}</span>
                            @else
                                <form method="POST" action="{{ route('cart.update') }}" data-ajax-cart-update class="flex items-center rounded-full border border-slate-200">@csrf @method('PATCH')<input type="hidden" name="key" value="{{ $line['key'] }}"><button type="submit" name="quantity" value="{{ max(0, $line['quantity'] - 1) }}" class="px-3 py-2" aria-label="{{ __('shop.cart.decrease_quantity') }}">−</button><span data-cart-quantity class="min-w-7 text-center text-sm">{{ $line['quantity'] }}</span><button type="submit" name="quantity" value="{{ $line['quantity'] + 1 }}" class="px-3 py-2" aria-label="{{ __('shop.cart.increase_quantity') }}">+</button></form>
                            @endif
                            <span data-cart-line-total class="w-16 text-right font-semibold">{{ \App\Support\CurrencyFormatter::render($line['total']) }}</span>
                            @if (! $viewOnlyMode)
                                <form method="POST" action="{{ route('cart.remove') }}" data-ajax-cart-remove>@csrf @method('DELETE')<input type="hidden" name="key" value="{{ $line['key'] }}"><button type="submit" class="text-xl text-slate-400 hover:text-rose-500" aria-label="{{ __('shop.cart.remove_item') }}">&times;</button></form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <aside class="h-fit rounded-2xl bg-slate-50 p-6 sm:p-8">
            <h2 class="text-xl font-semibold">{{ __('shop.cart.order_summary') }}</h2>
            <div data-coupon-controls class="mt-6 rounded-xl border border-slate-200 bg-white p-4">
                <label for="cart-coupon-code" class="text-sm font-semibold">{{ __('shop.cart.coupon_code') }}</label>
                <div class="mt-2 flex gap-2">
                    <input id="cart-coupon-code" data-coupon-input type="text" value="{{ $couponCode }}" maxlength="64" autocomplete="off" @disabled($viewOnlyMode) class="min-w-0 flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm uppercase disabled:bg-slate-100">
                    @if (! $viewOnlyMode)
                        <button type="button" data-apply-coupon data-url="{{ route('cart.coupon.apply') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ __('shop.cart.apply') }}</button>
                    @endif
                </div>
                @if (! $viewOnlyMode)
                    <button type="button" data-remove-coupon data-url="{{ route('cart.coupon.remove') }}" class="{{ $couponCode ? '' : 'hidden' }} mt-2 text-xs font-semibold text-rose-600">{{ __('shop.cart.remove_coupon') }}</button>
                @endif
            </div>
            <div class="mt-4 grid gap-4 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">{{ __('shop.cart.subtotal') }}</span><span data-cart-subtotal>{{ \App\Support\CurrencyFormatter::render($subtotal) }}</span></div>
                <div data-coupon-row class="{{ $discountAmount > 0 ? '' : 'hidden' }} flex justify-between text-emerald-700"><span data-coupon-label>{{ __('shop.cart.coupon') }}{{ $couponCode ? ' ('.$couponCode.')' : '' }}</span><span data-coupon-discount>{{ \App\Support\CurrencyFormatter::render($discountAmount) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">{{ __('shop.cart.tax') }}</span><span>{{ \App\Support\CurrencyFormatter::render(0) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">{{ __('shop.cart.delivery_fee') }}</span><span class="flex items-center gap-2"><span data-delivery-value class="{{ $freeDelivery ? 'hidden' : '' }}">{{ \App\Support\CurrencyFormatter::render($deliveryFee) }}</span><span data-free-delivery-badge class="{{ $freeDelivery ? '' : 'hidden' }} font-semibold text-emerald-700">{{ __('app.common.free') }}</span></span></div>
                <p data-free-delivery-notice class="{{ $remainingForFreeDelivery === null ? 'hidden' : '' }} text-xs text-emerald-700">{{ __('shop.cart.free_delivery_notice', ['amount' => \App\Support\CurrencyFormatter::render($remainingForFreeDelivery ?? 0)]) }}</p>
                <div class="flex justify-between border-t border-slate-200 pt-4 text-base font-semibold"><span>{{ __('shop.cart.total') }}</span><span data-cart-total>{{ \App\Support\CurrencyFormatter::render($total) }}</span></div>
            </div>
            @if ($viewOnlyMode)
                <div class="mt-7 rounded-full bg-slate-200 px-5 py-4 text-center text-sm font-bold text-slate-500">Checkout disabled in View Only mode</div>
            @else
                @auth<a href="{{ route('checkout.payment') }}" class="mt-7 block rounded-full bg-orange-500 px-5 py-4 text-center text-sm font-bold tracking-wide text-white hover:bg-orange-600">{{ __('shop.cart.checkout') }}</a>@else<a href="{{ route('login') }}" class="mt-7 block rounded-full bg-orange-500 px-5 py-4 text-center text-sm font-bold tracking-wide text-white">{{ __('shop.cart.login_checkout') }}</a>@endauth
            @endif
            <a href="{{ route('catalog.index') }}" class="mt-4 block text-center text-sm text-slate-500 underline">{{ __('shop.cart.continue_shopping') }}</a>
        </aside>
    </div>
</section>
@endsection
