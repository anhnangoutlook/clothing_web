@extends('backend.layouts.app')

@section('title', __('admin.order_detail.details').' '.$order->order_number)
@section('heading', __('admin.order_detail.details'))

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3"><div><a href="{{ auth()->user()->role === 'delivery' ? route('delivery-panel.index') : route('admin.orders.index') }}" class="text-sm text-slate-500">{{ __('admin.order_detail.all_orders') }}</a><h2 class="mt-2 text-2xl font-semibold">{{ __('admin.dashboard.order') }} #{{ $order->order_number }}</h2></div><div class="flex items-center gap-3"><a href="{{ auth()->user()->role === 'delivery' ? route('admin.orders.invoice', $order) : route('admin.orders.invoice', $order) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold">{{ __('admin.order_detail.invoice') }}</a><span data-status-badge data-status="{{ $order->status }}" class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold">{{ __('admin.orders.'.($order->status === 'preparing' ? 'processing' : $order->status)) }}</span></div></div>
@php($terminalStatus = $order->status === 'cancelled' ? 'cancelled' : 'completed')
@php($timelineLabel = $order->status === 'cancelled' ? __('admin.orders.cancelled') : __('admin.orders.completed'))
@php($timelineStatuses = ['pending' => __('admin.orders.pending'), 'preparing' => __('admin.orders.processing'), 'shipped' => __('admin.orders.shipped'), $terminalStatus => $timelineLabel])
<section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
    <div class="flex flex-wrap items-center justify-between gap-3"><h3 class="font-semibold">{{ __('admin.order_detail.state_timeline') }}</h3><p class="text-sm text-slate-500">{{ __('admin.order_detail.payment_status', ['status' => __('admin.orders.'.$order->payment_status)]) }}</p></div>
    <ol class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($timelineStatuses as $status => $label)
            @php($statusHistory = $order->statusHistories->where('status', $status)->last())
            <li data-order-timeline-step="{{ $status }}" class="rounded-xl border {{ $statusHistory ? 'border-emerald-200 bg-emerald-50' : 'border-slate-200 bg-slate-50' }} p-4">
                <div class="flex items-center gap-2"><span data-order-timeline-dot class="grid h-7 w-7 place-items-center rounded-full {{ $statusHistory ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">{{ $statusHistory ? '✓' : $loop->iteration }}</span><span data-order-timeline-label class="text-sm font-semibold">{{ $label }}</span></div>
                <p data-order-timeline-time class="mt-2 text-xs text-slate-500">{{ $statusHistory?->created_at?->format('M d, Y H:i') ?? __('admin.order_detail.not_reached') }}</p>
            </li>
        @endforeach
    </ol>
</section>
<div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-5 py-4"><h3 class="font-semibold">{{ __('admin.order_detail.items') }}</h3></div>
        <div class="divide-y divide-slate-100">
            @forelse ($order->items as $item)<div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4"><div><p class="font-medium">{{ $item->product_name }}</p><p class="mt-1 text-sm text-slate-500">{{ __('admin.order_detail.color', ['value' => $item->color ?: '—']) }} · {{ __('admin.order_detail.size', ['value' => $item->size ?: '—']) }} · {{ __('admin.order_detail.quantity', ['count' => $item->quantity]) }}</p></div><p class="font-semibold">${{ number_format($item->unit_price * $item->quantity, 2) }}</p></div>@empty<p class="p-5 text-sm text-slate-500">{{ __('admin.order_detail.empty_items') }}</p>@endforelse
        </div>
        <div class="space-y-2 border-t border-slate-100 px-5 py-4 text-sm"><div class="flex justify-between"><span class="text-slate-500">{{ __('admin.order_detail.subtotal') }}</span><span>${{ number_format($order->subtotal, 2) }}</span></div><div class="flex justify-between"><span class="text-slate-500">{{ __('admin.order_detail.total') }}</span><strong>${{ number_format($order->total, 2) }}</strong></div></div>
    </section>
    <div class="space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5"><h3 class="font-semibold">{{ __('admin.order_detail.customer_delivery') }}</h3><dl class="mt-4 grid grid-cols-[110px_1fr] gap-y-3 text-sm"><dt class="text-slate-500">{{ __('admin.order_detail.name') }}</dt><dd>{{ $order->shipping_name ?? $order->user?->name ?? __('admin.order_detail.guest') }}</dd><dt class="text-slate-500">{{ __('admin.order_detail.email') }}</dt><dd>{{ $order->user?->email ?? '—' }}</dd><dt class="text-slate-500">{{ __('admin.order_detail.phone') }}</dt><dd>{{ $order->shipping_phone ?? $order->user?->phone ?? '—' }}</dd><dt class="text-slate-500">{{ __('admin.order_detail.address') }}</dt><dd>{{ $order->shipping_address ?? '—' }}</dd></dl>@if ($order->shipping_lat !== null && $order->shipping_lng !== null)<a href="https://www.google.com/maps?q={{ $order->shipping_lat }},{{ $order->shipping_lng }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex text-sm font-semibold text-emerald-700">{{ __('admin.order_detail.open_maps') }}</a>@endif</section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <h3 class="font-semibold">{{ __('admin.order_detail.payment') }}</h3>
            <p class="mt-3 flex flex-wrap items-center gap-2 text-sm"><span>{{ __('shop.checkout.methods.'.$order->payment_method.'.display') }}</span><span data-payment-status class="inline-flex rounded-full px-3 py-1 text-xs {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($order->payment_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ __('admin.orders.'.$order->payment_status) }}</span></p>
            @if ($order->payment_method === 'bank_transfer' && $order->payment_slip)
                <a target="_blank" rel="noopener" href="{{ asset('storage/'.$order->payment_slip) }}" class="mt-3 inline-block">
                    <img src="{{ asset('storage/'.$order->payment_slip) }}" alt="{{ __('admin.order_detail.payment_slip_alt', ['order' => $order->order_number]) }}" class="h-28 w-40 rounded-lg border border-slate-200 object-cover">
                    <span class="mt-1 block text-xs font-semibold text-emerald-700">{{ __('admin.order_detail.view_slip') }}</span>
                </a>
            @endif
            @if ($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending')
                <div class="mt-4 grid gap-2">
                    <form method="POST" action="{{ route('admin.orders.confirm', $order) }}" data-ajax-status data-ajax-confirm-payment>
                        @csrf
                        <button class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white">{{ __('admin.order_detail.approve_payment') }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.orders.reject', $order) }}" data-ajax-status>
                        @csrf
                        <button class="w-full rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white">{{ __('admin.order_detail.reject_payment') }}</button>
                    </form>
                </div>
            @endif
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <h3 class="font-semibold">{{ __('admin.order_detail.update_shipping') }}</h3>
            <form method="POST" action="{{ auth()->user()->role === 'delivery' ? route('delivery-panel.orders.status', $order) : route('admin.orders.status', $order) }}" data-ajax-status class="mt-4 grid gap-3">
                @csrf
                @method('PATCH')
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    {{ __('admin.order_detail.order_status') }}
                    <select name="status" class="min-w-0 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm">
                        @foreach (['pending' => 'pending', 'preparing' => 'processing', 'shipped' => 'shipped', 'completed' => 'completed', 'cancelled' => 'cancelled'] as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ __('admin.orders.'.$label) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    {{ __('admin.order_detail.courier_name') }}
                    <input type="text" name="courier_name" maxlength="255" value="{{ $order->courier_name }}" placeholder="{{ __('admin.order_detail.courier_placeholder') }}" class="min-w-0 rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                </label>
                <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                    {{ __('admin.order_detail.tracking_number') }}
                    <input type="text" name="tracking_number" maxlength="255" value="{{ $order->tracking_number }}" placeholder="{{ __('admin.order_detail.tracking_placeholder') }}" class="min-w-0 rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                </label>
                <button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">{{ __('admin.order_detail.save_shipping') }}</button>
            </form>
        </section>
    </div>
</div>
@if ($order->deliveryExceptions->isNotEmpty())
    <section class="mt-6 rounded-2xl border border-amber-200 bg-white p-5 sm:p-7">
        <h3 class="font-semibold">Delivery exceptions</h3>
        <div class="mt-4 grid gap-4">
            @foreach ($order->deliveryExceptions as $exception)
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold">{{ str_replace('_', ' ', ucfirst($exception->reason)) }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ ucfirst($exception->status) }} · {{ ucfirst($exception->priority) }} priority</p>
                        </div>
                        @if ($exception->resolved_at)
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ str_replace('_', ' ', ucfirst($exception->resolution_type)) }}</span>
                        @endif
                    </div>
                    @if ($exception->description)
                        <p class="mt-3 text-sm text-slate-600">{{ $exception->description }}</p>
                    @endif
                    @if (! in_array($exception->status, ['resolved', 'rejected'], true))
                        <form method="POST" action="{{ auth()->user()->role === 'delivery' ? route('delivery-panel.delivery-exceptions.resolve', $exception) : route('admin.delivery-exceptions.resolve', $exception) }}" class="mt-4 grid gap-3 md:grid-cols-2">
                            @csrf
                            @method('PATCH')
                            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                                Resolution
                                <select name="resolution" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                                    <option value="replacement">Replacement</option>
                                    <option value="restock_after_qc">Restock after QC</option>
                                    <option value="damaged_writeoff">Damaged write-off</option>
                                    <option value="refund">Refund</option>
                                    <option value="rejected">Reject exception</option>
                                </select>
                            </label>
                            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                                Refund amount
                                <input type="number" name="refund_amount" min="0" step="0.01" value="{{ $order->total }}" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            </label>
                            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                                Order item ID for QC restock
                                <input type="number" name="order_item_id" min="1" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            </label>
                            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                                Restocked quantity
                                <input type="number" name="restocked_quantity" min="1" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            </label>
                            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                                QC status
                                <select name="qc_status" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                                    <option value="passed">QC passed</option>
                                    <option value="failed">QC failed</option>
                                </select>
                            </label>
                            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                                Replacement quantity
                                <input type="number" name="replacement_quantity" min="1" value="1" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            </label>
                            <label class="grid gap-1.5 text-sm font-medium text-slate-700">
                                Replacement tracking number
                                <input type="text" name="replacement_tracking_number" maxlength="255" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            </label>
                            <label class="grid gap-1.5 text-sm font-medium text-slate-700 md:col-span-2">
                                Audit note
                                <input type="text" name="admin_note" maxlength="2000" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                            </label>
                            <button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white md:col-span-2">Resolve exception</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endif
@if ($order->refundRequests->isNotEmpty())
    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h3 class="font-semibold">{{ __('admin.order_detail.refund_reports') }}</h3>
            <a href="{{ route('admin.refunds.index') }}" class="text-sm font-semibold text-emerald-700">{{ __('admin.order_detail.all_refunds') }}</a>
        </div>
        <div class="grid gap-4">
            @foreach ($order->refundRequests as $refundRequest)
                @include('backend.refunds._request', ['refundRequest' => $refundRequest])
            @endforeach
        </div>
    </section>
@endif
@endsection
