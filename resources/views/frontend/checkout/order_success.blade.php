@extends('frontend.layouts.master')

@section('title', __('shop.checkout.order_success').' — Fashion')

@section('content')
<section class="mx-auto max-w-xl px-5 py-24 text-center">
    <div class="mx-auto grid h-24 w-24 place-items-center rounded-full bg-emerald-100 text-5xl text-emerald-600">✓</div>
    <p class="mt-7 text-xs font-bold uppercase tracking-[.25em] text-orange-600">{{ __('shop.checkout.thank_you') }}</p>
    <h1 class="mt-2 text-4xl font-semibold">{{ __('shop.checkout.order_success') }}</h1>
    <p class="mt-4 text-slate-500" id="order-status">{{ __('shop.checkout.order_status', ['number' => $order->order_number, 'status' => __('shop.orders.payment_'.$order->payment_status)]) }}</p>
    @if ($order->payment_method === 'stripe')
        <p class="mt-3 text-sm text-slate-500">{{ __('shop.checkout.inventory_reserved') }}</p>
        @if ($order->stripe_checkout_url)
            <a id="stripe-checkout" href="{{ $order->stripe_checkout_url }}" class="mt-6 inline-block rounded-full bg-orange-500 px-7 py-3 font-semibold text-white">{{ __('shop.checkout.secure_payment') }}</a>
        @else
            <p class="mt-3 text-sm text-slate-500">{{ __('shop.checkout.preparing_checkout') }}</p>
        @endif
    @endif
    <div class="mt-8 flex flex-wrap justify-center gap-3"><a href="{{ route('my-orders.show', $order) }}" class="rounded-full bg-orange-500 px-7 py-3 font-semibold text-white">{{ __('shop.orders.track') }}</a><a href="{{ route('catalog.index') }}" class="rounded-full border border-slate-200 px-7 py-3 font-semibold">{{ __('shop.cart.continue_shopping') }}</a></div>
</section>
@if ($order->payment_method === 'stripe' && $order->stripe_checkout_url === null && $order->status === 'pending')
    <script>
        const orderStatusUrl = @json(route('checkout.status', $order));
        const checkoutStatus = document.getElementById('order-status');
        const checkoutPoll = window.setInterval(async () => {
            const response = await fetch(orderStatusUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) {
                window.clearInterval(checkoutPoll);
                checkoutStatus.textContent = @js(__('shop.checkout.refresh_failed'));
                return;
            }
            const status = await response.json();
            if (status.checkout_url) {
                window.clearInterval(checkoutPoll);
                window.location.assign(status.checkout_url);
            } else if (status.payment_status === 'failed' || status.payment_status === 'expired') {
                window.clearInterval(checkoutPoll);
                checkoutStatus.textContent = @js(__('shop.checkout.payment_start_failed'));
            }
        }, 2000);
    </script>
@endif
@endsection
