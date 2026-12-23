@extends('frontend.layouts.master')

@section('title', __('shop.orders.title').' — Fashion')

@section('content')
<section class="mx-auto max-w-[1280px] px-5 py-12 lg:px-10">
    <a href="{{ route('profile.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a><h1 class="mt-3 text-3xl font-semibold">{{ __('shop.orders.title') }}</h1>
    <form method="GET" class="mt-6 flex max-w-md gap-2"><input name="search" value="{{ request('search') }}" placeholder="{{ __('shop.orders.search_order') }}" class="min-w-0 flex-1 rounded-full border border-slate-200 px-4 py-2.5 text-sm"><button class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">{{ __('shop.orders.search') }}</button></form>
    <nav class="mt-6 flex gap-2 overflow-x-auto border-b border-slate-200 pb-2 text-sm">@foreach ([['status'=>null,'label'=>'shop.orders.all','icon'=>null],['status'=>'to-pay','label'=>'shop.orders.to_pay','icon'=>'topay.svg'],['status'=>'to-ship','label'=>'shop.orders.to_ship','icon'=>'ship.svg'],['status'=>'to-receive','label'=>'shop.orders.to_receive','icon'=>'reeive.svg'],['status'=>'refunds','label'=>'shop.orders.refunds','icon'=>'refund.svg'],['status'=>'to-review','label'=>'shop.orders.to_review','icon'=>'review.svg']] as $tab)<a href="{{ route('account.orders', array_filter(['status'=>$tab['status'],'search'=>request('search')])) }}" class="inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-full px-4 py-2 {{ request('status') === $tab['status'] ? 'bg-orange-500 text-white' : 'bg-slate-100 text-slate-600' }}">@if ($tab['icon'])<img src="{{ asset('img/'.$tab['icon']) }}" class="h-5 w-5 object-contain" alt="" aria-hidden="true">@endif{{ __($tab['label']) }}</a>@endforeach</nav>
    <div class="mt-6 space-y-4">
        @forelse ($orders as $order)
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4"><div><p class="text-xs text-slate-500">{{ __('shop.orders.order', ['number' => $order->order_number]) }}</p><p class="mt-1 text-sm font-semibold">{{ $order->created_at->format('M d, Y') }}</p></div><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold capitalize text-emerald-700">{{ __('shop.orders.status_'.($order->status === 'preparing' ? 'preparing' : $order->status)) }}</span></header>
                @if ($order->refundRequests->isNotEmpty())
                    <div class="grid gap-3 border-b border-slate-100 bg-slate-50 px-5 py-4">
                        @foreach ($order->refundRequests as $refundRequest)
                            <article class="rounded-xl border border-slate-200 bg-white p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-semibold">{{ __('shop.orders.problem_report') }} · {{ __('shop.refunds.'.$refundRequest->reason) }}</p>
                                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">
                                        @if ($refundRequest->status === 'pending')
                                            {{ __('shop.refunds.pending_review') }}
                                        @elseif ($refundRequest->status === 'rejected')
                                            {{ __('shop.refunds.rejected') }}
                                        @elseif ($refundRequest->solution_type === 'replacement')
                                            {{ __('shop.refunds.resolved') }}
                                        @else
                                            {{ __('shop.refunds.approved_refunded') }}
                                        @endif
                                    </span>
                                </div>
                                <p class="mt-1 text-sm text-slate-600">{{ __('shop.orders.preferred_solution') }}: {{ __('shop.refunds.'.$refundRequest->solution_type) }}</p>
                                @if ($refundRequest->description)<p class="mt-2 text-sm text-slate-600">{{ $refundRequest->description }}</p>@endif
                                @if ($refundRequest->admin_note)<p class="mt-2 text-sm text-slate-600">{{ __('shop.refunds.admin_note') }}: {{ $refundRequest->admin_note }}</p>@endif
                            </article>
                        @endforeach
                    </div>
                @endif
                <div class="divide-y divide-slate-100 px-5">
                    @foreach ($order->items as $item)<div class="flex flex-wrap items-center justify-between gap-4 py-4"><div class="flex items-center gap-4"><div class="grid h-16 w-16 place-items-center rounded-xl bg-slate-100 text-2xl text-slate-400">♧</div><div><p class="font-semibold">{{ $item->product_name }}</p><p class="mt-1 text-xs text-slate-500">{{ $item->size }} {{ $item->color }} · x{{ $item->quantity }}</p><p class="mt-1 text-xs text-slate-500">{{ __('shop.orders.unit_price') }} {{ \App\Support\CurrencyFormatter::render($item->unit_price) }}</p></div></div><p class="font-semibold">{{ \App\Support\CurrencyFormatter::render($item->unit_price * $item->quantity) }}</p></div>@endforeach
                </div>
                <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4"><p class="text-sm text-slate-500">{{ __('shop.checkout.methods.'.$order->payment_method.'.display') }} · {{ __('shop.orders.payment_'.$order->payment_status) }}<strong class="ml-3 text-slate-900">{{ __('shop.orders.total') }} {{ \App\Support\CurrencyFormatter::render($order->total) }}</strong></p>
                    <a href="{{ route('my-orders.show', $order) }}" class="rounded-full border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:border-orange-400">{{ __('shop.orders.track') }}</a>
                    <a href="{{ route('my-orders.invoice', $order) }}" class="rounded-full border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">{{ __('shop.orders.invoice') }}</a>
                    @if ($order->orderReturns->isNotEmpty())<span class="rounded-full bg-rose-100 px-4 py-2 text-xs font-semibold capitalize text-rose-800">{{ __('shop.refunds.return_status.'.$order->orderReturns->first()->status) }}</span>@elseif (in_array($order->payment_method, ['online', 'bank_transfer', 'khqr'], true) && $order->payment_status === 'pending' && !$order->payment_slip)<form method="POST" action="{{ route('checkout.retry', $order) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">@csrf<input type="file" name="payment_slip" accept="image/*" required class="max-w-40 text-xs"><button class="rounded-full bg-orange-500 px-4 py-2 text-xs font-semibold text-white">{{ __('shop.orders.pay_now') }}</button></form>@elseif ($order->payment_status === 'pending' && in_array($order->payment_method, ['online', 'bank_transfer', 'khqr'], true))<span class="rounded-full bg-amber-100 px-4 py-2 text-xs font-semibold text-amber-800">{{ __('shop.orders.awaiting_verification') }}</span>@elseif ($order->status === 'preparing')<span class="rounded-full bg-sky-100 px-4 py-2 text-xs font-semibold text-sky-800">{{ __('shop.orders.status_preparing') }}</span>@elseif ($order->status === 'shipped')<span class="rounded-full bg-indigo-100 px-4 py-2 text-xs font-semibold text-indigo-800">{{ __('shop.orders.status_shipped') }}</span>@elseif ($order->status === 'completed')<span class="rounded-full bg-emerald-100 px-4 py-2 text-xs font-semibold text-emerald-800">{{ __('shop.orders.received_stars') }}</span>@elseif ($order->status === 'refunded')<span class="rounded-full bg-rose-100 px-4 py-2 text-xs font-semibold text-rose-800">{{ __('shop.orders.refund_requested') }}</span>@else<span class="rounded-full bg-slate-200 px-4 py-2 text-xs font-semibold text-slate-700">{{ __('shop.orders.status_'.$order->status) }}</span>@endif
                    @if ($order->status === 'shipped')
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('my-orders.show', $order) }}#returns-refunds" class="rounded-full border border-orange-300 px-4 py-2 text-xs font-semibold text-orange-700 hover:bg-orange-50">{{ __('shop.orders.report_refund') }}</a>
                            <button type="button" onclick="document.getElementById('order-received-modal-{{ $order->id }}').showModal()" class="rounded-full bg-orange-500 px-4 py-2 text-xs font-semibold text-white hover:bg-orange-600">{{ __('shop.orders.order_received') }}</button>
                        </div>
                    @endif
                </footer>
                @if ($order->status === 'shipped')
                    <dialog id="order-received-modal-{{ $order->id }}" class="w-[calc(100%_-_2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-0 shadow-2xl backdrop:bg-slate-900/50">
                        <div class="grid gap-4 p-6">
                            <h2 class="text-xl font-semibold">{{ __('shop.refunds.confirm_receipt') }}</h2>
                            <p class="text-sm leading-6 text-slate-600">{{ __('shop.refunds.received_question') }}</p>
                            <div class="flex justify-end gap-3">
                                <button type="button" onclick="this.closest('dialog').close()" class="rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600">{{ __('shop.refunds.not_yet') }}</button>
                                <form method="POST" action="{{ route('account.orders.receive', $order) }}">
                                    @csrf
                                    <button class="rounded-full bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">{{ __('shop.refunds.confirm') }}</button>
                                </form>
                            </div>
                        </div>
                    </dialog>
                @endif
            </article>
        @empty
            <div class="rounded-2xl bg-slate-50 p-12 text-center"><p class="font-medium">{{ __('shop.orders.no_results') }}</p><a href="{{ route('catalog.index') }}" class="mt-3 inline-block text-sm text-orange-600 underline">{{ __('shop.orders.explore') }}</a></div>
        @endforelse
    </div>
    <div class="mt-8">{{ $orders->links() }}</div>
</section>
@endsection
