@extends('frontend.layouts.master')

@section('title', __('shop.checkout.payment_success').' — Fashion')

@section('content')
<section class="mx-auto max-w-xl px-5 py-24 text-center">
    <div class="mx-auto grid h-24 w-24 place-items-center rounded-full bg-emerald-100 text-5xl text-emerald-600">✓</div>
    <p class="mt-7 text-xs font-bold uppercase tracking-[.25em] text-orange-600">{{ __('shop.checkout.payment_received') }}</p>
    <h1 class="mt-2 text-4xl font-semibold">{{ __('shop.checkout.payment_success') }}</h1>
    <p class="mt-4 text-slate-500">{{ __('shop.orders.order', ['number' => $order->order_number]) }} · {{ \App\Support\CurrencyFormatter::render($order->total) }}</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3"><a href="{{ route('account.orders') }}" class="rounded-full bg-orange-500 px-7 py-3 font-semibold text-white">{{ __('shop.orders.view_details') }}</a><a href="{{ route('catalog.index') }}" class="rounded-full border border-slate-200 px-7 py-3 font-semibold">{{ __('shop.cart.continue_shopping') }}</a></div>
</section>
@endsection
