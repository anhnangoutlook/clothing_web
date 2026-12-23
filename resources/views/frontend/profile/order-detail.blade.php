@extends('frontend.layouts.master')

@section('title', __('shop.orders.order_number', ['number' => $order->order_number]).' — Fashion')

@section('content')
@php
    $historyByStatus = $order->statusHistories->sortBy('created_at')->keyBy('status');
    $currentStatus = $order->status;
    $currentStep = match ($currentStatus) {
        'pending', 'paid' => 1,
        'preparing' => 2,
        'shipped' => 3,
        'completed' => 4,
        default => null,
    };
    $paidAt = $order->paid_at ?? $order->payment_verified_at ?? $historyByStatus->get('paid')?->created_at;
    $preparingAt = $order->preparing_at ?? $historyByStatus->get('preparing')?->created_at;
    $shippedAt = $order->shipped_at ?? $historyByStatus->get('shipped')?->created_at;
    $completedAt = $order->completed_at ?? $historyByStatus->get('completed')?->created_at;
    $timelineSteps = [
        ['status' => 'placed', 'label' => __('shop.tracking.placed'), 'timestamp' => $order->created_at],
        ['status' => 'paid', 'label' => __('shop.tracking.paid'), 'timestamp' => $paidAt],
        ['status' => 'preparing', 'label' => __('shop.tracking.preparing'), 'timestamp' => $preparingAt],
        ['status' => 'shipped', 'label' => __('shop.tracking.shipped'), 'timestamp' => $shippedAt],
        ['status' => 'completed', 'label' => __('shop.tracking.completed'), 'timestamp' => $completedAt],
    ];
    $returnRequest = $order->orderReturns->first();
    $activeRefundRequest = $order->refundRequests->first(fn ($refundRequest) => in_array($refundRequest->status, ['pending', 'approved'], true));
@endphp
<style>
    .order-timeline-scroll{overflow-x:auto;padding:0 0 8px}
    .order-timeline-steps{display:flex;list-style:none;margin:0;padding:0;min-width:850px}
    .order-timeline-step{position:relative;flex:1 1 0;min-width:0;text-align:center}
    .order-timeline-connector{position:absolute;z-index:0;top:17px;left:50%;right:-50%;height:2px;background:#e2e8f0}
    .order-timeline-connector.is-complete{background:#10b981}
    .order-timeline-marker{position:relative;z-index:1;display:grid;width:36px;height:36px;margin:0 auto 10px;place-items:center;border:2px solid #cbd5e1;border-radius:9999px;background:#fff;color:#64748b;font-size:14px;font-weight:700}
    .order-timeline-marker.is-complete{border-color:#059669;background:#059669;color:#fff}
    .order-timeline-marker.is-active{border-color:#f97316;box-shadow:0 0 0 4px #ffedd5;color:#c2410c}
    .order-timeline-marker.is-active.is-complete{background:#f97316;color:#fff}
    .order-timeline-label{display:block;color:#64748b;font-size:14px;font-weight:600}
    .order-timeline-label.is-active,.order-timeline-label.is-complete{color:#0f172a}
    .order-timeline-time{display:block;margin-top:5px;color:#64748b;font-size:12px}
</style>
<section class="mx-auto max-w-[1100px] px-5 py-12 lg:px-10">
    <a href="{{ route('my-orders.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a>
    <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-xs font-bold uppercase tracking-[.2em] text-orange-600">{{ __('shop.tracking.title') }}</p><h1 class="mt-1 text-3xl font-semibold">{{ __('shop.orders.order_number', ['number' => $order->order_number]) }}</h1><a href="{{ route('my-orders.invoice', $order) }}" class="mt-3 inline-flex rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">{{ __('shop.orders.invoice') }}</a></div>
        <p class="text-sm text-slate-500">{{ __('shop.tracking.placed') }} {{ $order->created_at->format('M d, Y · g:i A') }}</p>
    </div>
    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <h2 class="text-lg font-semibold">{{ __('shop.tracking.timeline') }}</h2>
        <div class="order-timeline-scroll mt-6">
        <ol class="order-timeline-steps" aria-label="{{ __('shop.tracking.progress') }}">
            @foreach ($timelineSteps as $index => $step)
                @php($isComplete = $currentStatus === 'completed' || ($currentStep !== null && $index < $currentStep && ($step['status'] !== 'paid' || $order->payment_status === 'paid' || $paidAt !== null)) || ($currentStep === null && $step['timestamp'] !== null))
                @php($isActive = $currentStep !== null && $index === $currentStep)
                <li class="order-timeline-step">
                    @unless ($loop->last)
                        <span class="order-timeline-connector {{ $isComplete ? 'is-complete' : '' }}"></span>
                    @endunless
                    <span class="order-timeline-marker {{ $isComplete ? 'is-complete' : '' }} {{ $isActive ? 'is-active' : '' }}">{{ $isComplete ? '✓' : $index + 1 }}</span>
                    <span class="order-timeline-label {{ $isComplete ? 'is-complete' : '' }} {{ $isActive ? 'is-active' : '' }}">{{ $step['label'] }}</span>
                    @if ($step['timestamp'])
                        <time class="order-timeline-time" datetime="{{ $step['timestamp']->toIso8601String() }}">{{ $step['timestamp']->format('M d, Y · g:i:s A') }}</time>
                    @elseif ($step['status'] === 'paid' && $order->payment_status !== 'paid')
                        <span class="order-timeline-time">{{ __('shop.tracking.awaiting_payment') }}</span>
                    @else
                        <span class="order-timeline-time">{{ __('shop.tracking.awaiting_update') }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
        </div>
        @if (! in_array($currentStatus, ['pending', 'paid', 'preparing', 'shipped', 'completed'], true))
            <p class="mt-4 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600">{{ __('shop.tracking.current_status') }}: {{ __('shop.orders.status_'.$currentStatus) }}</p>
        @endif
    </section>
    @if ($order->courier_name || $order->tracking_number)
        <section class="mt-6 rounded-2xl border border-orange-200 bg-orange-50 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('shop.tracking.shipping_information') }}</h2>
            <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                @if ($order->courier_name)
                    <div><dt class="text-slate-500">{{ __('shop.tracking.courier') }}</dt><dd class="mt-1 font-semibold text-slate-900">{{ $order->courier_name }}</dd></div>
                @endif
                @if ($order->tracking_number)
                    <div>
                        <dt class="text-slate-500">{{ __('shop.tracking.tracking_number') }}</dt>
                        <dd class="mt-1 flex flex-wrap items-center gap-2">
                            <span class="font-semibold text-slate-900">{{ $order->tracking_number }}</span>
                            <button type="button" data-copy-tracking-number="{{ $order->tracking_number }}" class="rounded-full border border-orange-300 bg-white px-3 py-1.5 text-xs font-semibold text-orange-700 hover:bg-orange-100">{{ __('shop.tracking.copy_tracking_number') }}</button>
                        </dd>
                    </div>
                @endif
            </dl>
        </section>
    @endif
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-semibold">{{ __('shop.tracking.items') }}</h2></div>
        <div class="divide-y divide-slate-100 px-5">
            @foreach ($order->items as $item)
                <article class="flex flex-wrap items-center justify-between gap-4 py-4">
                    <div><p class="font-semibold">{{ $item->product_name }}</p><p class="mt-1 text-sm text-slate-500">{{ __('shop.tracking.color_size_quantity', ['color' => $item->color ?: '—', 'size' => $item->size ?: '—', 'quantity' => $item->quantity]) }}</p><p class="mt-1 text-xs text-slate-500">{{ __('shop.tracking.unit_price') }} {{ \App\Support\CurrencyFormatter::render($item->unit_price) }}</p></div>
                    <p class="font-semibold">{{ \App\Support\CurrencyFormatter::render($item->unit_price * $item->quantity) }}</p>
                </article>
            @endforeach
        </div>
        <div class="flex justify-between border-t border-slate-100 bg-slate-50 px-5 py-4 font-semibold"><span>{{ __('shop.tracking.order_total') }}</span><span>{{ \App\Support\CurrencyFormatter::render($order->total) }}</span></div>
    </section>
    <section id="returns-refunds" class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <h2 class="text-lg font-semibold">{{ __('shop.refunds.title') }}</h2>
        @if ($order->refundRequests->isNotEmpty())
            <div class="mt-4 grid gap-3">
                @foreach ($order->refundRequests as $refundRequest)
                    <article class="rounded-xl bg-slate-50 p-4">
                        <p class="text-sm font-semibold">{{ __('shop.refunds.problem_report') }}: <span class="capitalize">{{ __('shop.refunds.'.$refundRequest->reason) }}</span></p>
                        <p class="mt-1 text-sm text-slate-600">{{ __('shop.refunds.preferred_solution') }}: {{ __('shop.refunds.'.$refundRequest->solution_type) }}</p>
                        <p class="mt-1 text-sm font-medium text-slate-700">{{ __('app.common.status') }}:
                            @if ($refundRequest->status === 'pending')
                                {{ __('shop.refunds.pending_review') }}
                            @elseif ($refundRequest->status === 'rejected')
                                {{ __('shop.refunds.rejected') }}
                            @elseif ($refundRequest->solution_type === 'replacement')
                                {{ __('shop.refunds.resolved') }}
                            @else
                                {{ __('shop.refunds.approved_refunded') }}
                            @endif
                        </p>
                        @if ($refundRequest->description)<p class="mt-2 text-sm text-slate-600">{{ $refundRequest->description }}</p>@endif
                        @if ($refundRequest->admin_note)<p class="mt-2 text-sm text-slate-600">{{ __('shop.refunds.admin_note') }}: {{ $refundRequest->admin_note }}</p>@endif
                    </article>
                @endforeach
            </div>
        @endif
        @if ($returnRequest)
            <div class="mt-4 rounded-xl bg-slate-50 p-4">
                <p class="text-sm font-semibold">{{ __('shop.refunds.request_status') }}: <span class="capitalize">{{ __('shop.refunds.return_status.'.$returnRequest->status) }}</span></p>
                <p class="mt-2 text-sm text-slate-600">{{ $returnRequest->reason }}</p>
                @if ($returnRequest->admin_note)<p class="mt-2 text-sm text-slate-500">{{ __('shop.refunds.admin_note') }}: {{ $returnRequest->admin_note }}</p>@endif
            </div>
        @endif
        @if ($activeRefundRequest)
            <p class="mt-4 text-sm text-slate-500">{{ __('shop.refunds.already_reviewing') }}</p>
            @if ($order->status === 'shipped')
                <button type="button" onclick="document.getElementById('order-received-modal-{{ $order->id }}').showModal()" class="mt-4 rounded-full bg-orange-500 px-5 py-3 text-sm font-semibold text-white hover:bg-orange-600">{{ __('shop.refunds.order_received') }}</button>
            @endif
        @elseif (in_array($order->status, ['shipped', 'completed'], true))
            <p class="mt-1 text-sm text-slate-500">{{ __('shop.refunds.issue_prompt') }}</p>
            <div class="mt-4 flex flex-wrap gap-3">
                <button type="button" onclick="document.getElementById('refund-request-modal-{{ $order->id }}').showModal()" class="rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-orange-600">{{ __('shop.refunds.report_problem') }}</button>
                @if ($order->status === 'shipped')
                    <button type="button" onclick="document.getElementById('order-received-modal-{{ $order->id }}').showModal()" class="rounded-full bg-orange-500 px-5 py-3 text-sm font-semibold text-white hover:bg-orange-600">{{ __('shop.refunds.order_received') }}</button>
                @endif
            </div>
            <dialog id="refund-request-modal-{{ $order->id }}" class="w-[calc(100%_-_2rem)] max-w-xl rounded-2xl border border-slate-200 bg-white p-0 shadow-2xl backdrop:bg-slate-900/50">
                <form method="POST" action="{{ route('my-orders.refund-requests.store', $order) }}" enctype="multipart/form-data" class="grid gap-5 p-6 sm:p-8">
                    @csrf
                    <div class="flex items-start justify-between gap-4">
                        <div><p class="text-xs font-bold uppercase tracking-[.2em] text-orange-600">{{ __('shop.refunds.support') }}</p><h3 class="mt-1 text-xl font-semibold">{{ __('shop.refunds.problem_report') }}</h3></div>
                        <button type="button" onclick="this.closest('dialog').close()" class="rounded-full px-3 py-1 text-xl text-slate-500 hover:bg-slate-100" aria-label="{{ __('app.actions.close') }}">×</button>
                    </div>
                    <label class="grid gap-2 text-sm font-medium text-slate-700">
                        {{ __('shop.refunds.reason') }}
                        <select name="reason" required class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                            <option value="">{{ __('shop.refunds.select_reason') }}</option>
                            <option value="damaged" @selected(old('reason') === 'damaged')>{{ __('shop.refunds.damaged') }}</option>
                            <option value="wrong_item" @selected(old('reason') === 'wrong_item')>{{ __('shop.refunds.wrong_item') }}</option>
                            <option value="wrong_size" @selected(old('reason') === 'wrong_size')>{{ __('shop.refunds.wrong_size') }}</option>
                            <option value="missing_item" @selected(old('reason') === 'missing_item')>{{ __('shop.refunds.missing_item') }}</option>
                            <option value="other" @selected(old('reason') === 'other')>{{ __('shop.refunds.other') }}</option>
                        </select>
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-slate-700">
                        {{ __('shop.refunds.solution') }}
                        <select name="solution_type" required class="rounded-xl border border-slate-200 bg-white px-4 py-3">
                            <option value="">{{ __('shop.refunds.select_solution') }}</option>
                            <option value="wallet_refund" @selected(old('solution_type') === 'wallet_refund')>{{ __('shop.refunds.wallet_refund') }}</option>
                            <option value="bank_refund" @selected(old('solution_type') === 'bank_refund')>{{ __('shop.refunds.bank_refund') }}</option>
                            <option value="replacement" @selected(old('solution_type') === 'replacement')>{{ __('shop.refunds.replacement') }}</option>
                        </select>
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-slate-700">
                        {{ __('shop.refunds.details') }}
                        <textarea name="description" rows="4" maxlength="2000" placeholder="{{ __('shop.refunds.details_placeholder') }}" class="rounded-xl border border-slate-200 px-4 py-3 font-normal">{{ old('description') }}</textarea>
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-slate-700">
                        {{ __('shop.refunds.proof_photo') }} <span class="font-normal text-slate-500">{{ __('shop.refunds.proof_requirements') }}</span>
                        <input type="file" name="proof_image" accept="image/jpeg,image/png,image/webp" class="rounded-xl border border-slate-200 px-4 py-3 text-sm">
                    </label>
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="this.closest('dialog').close()" class="rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600">{{ __('app.actions.cancel') }}</button>
                        <button class="rounded-full bg-orange-500 px-5 py-3 text-sm font-semibold text-white hover:bg-orange-600">{{ __('shop.refunds.submit_report') }}</button>
                    </div>
                </form>
            </dialog>
            @if ($errors->hasAny(['reason', 'solution_type', 'description', 'proof_image']))
                <script>document.getElementById('refund-request-modal-{{ $order->id }}').showModal()</script>
            @endif
        @else
            <p class="mt-1 text-sm text-slate-500">{{ __('shop.refunds.available_after_delivery') }}</p>
        @endif
        @if ($order->status === 'shipped')
            <dialog id="order-received-modal-{{ $order->id }}" class="w-[calc(100%_-_2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-0 shadow-2xl backdrop:bg-slate-900/50">
                <div class="grid gap-4 p-6">
                    <h3 class="text-xl font-semibold">{{ __('shop.refunds.confirm_receipt') }}</h3>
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
    </section>
</section>
@if ($order->tracking_number)
    <script>
        document.querySelectorAll('[data-copy-tracking-number]').forEach((button) => {
            button.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(button.dataset.copyTrackingNumber);
                    window.showToast?.({ message: @js(__('shop.tracking.copied')), type: 'success' });
                } catch (error) {
                    window.showToast?.({ message: @js(__('shop.tracking.copy_failed')), type: 'error' });
                }
            });
        });
    </script>
@endif
@endsection
