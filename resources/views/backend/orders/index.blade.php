@extends('backend.layouts.app')

@section('title', __('admin.orders.title'))
@section('heading', __('admin.orders.title'))

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div><h2 class="text-2xl font-semibold">{{ __('admin.orders.all_orders') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.orders.description') }}</p></div>
    <a href="{{ route('admin.orders.pending') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold">{{ __('admin.orders.payment_queue') }}</a>
</div>
<form method="GET" class="mb-4 flex flex-wrap gap-3 rounded-2xl border border-slate-200 bg-white p-4">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('admin.orders.search_placeholder') }}" class="min-w-52 flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
    <select name="status" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm"><option value="">{{ __('admin.orders.all_statuses') }}</option>@foreach (['pending' => 'pending', 'preparing' => 'processing', 'shipped' => 'shipped', 'completed' => 'completed', 'cancelled' => 'cancelled'] as $value => $key)<option value="{{ $value }}" @selected(request('status') === $value)>{{ __('admin.orders.'.$key) }}</option>@endforeach</select>
    <div><label for="orders-from" class="mb-1 block text-xs font-semibold text-slate-500">{{ __('admin.common.from') }}</label><input id="orders-from" type="date" name="from" value="{{ request('from') }}" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></div>
    <div><label for="orders-to" class="mb-1 block text-xs font-semibold text-slate-500">{{ __('admin.common.to') }}</label><input id="orders-to" type="date" name="to" value="{{ request('to') }}" class="rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></div>
    <button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">{{ __('admin.common.filter') }}</button>
    @if (auth()->user()->role !== 'staff')
        <button formaction="{{ route('admin.reports.orders.export') }}" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white">{{ __('admin.common.export_csv') }}</button>
    @endif
</form>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="overflow-x-auto"><table class="w-full min-w-[850px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">{{ __('admin.dashboard.order') }}</th><th class="px-5 py-4">{{ __('admin.orders.customer') }}</th><th class="px-5 py-4">{{ __('admin.orders.items') }}</th><th class="px-5 py-4">{{ __('admin.orders.total') }}</th><th class="px-5 py-4">{{ __('admin.orders.payment') }}</th><th class="px-5 py-4">{{ __('admin.orders.status') }}</th><th class="px-5 py-4">{{ __('admin.orders.placed') }}</th><th class="px-5 py-4"></th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse ($orders as $order)<tr><td class="px-5 py-4 font-semibold">#{{ $order->order_number }}</td><td class="px-5 py-4">{{ $order->shipping_name ?? $order->user?->name ?? __('admin.common.guest') }}<span class="block text-xs text-slate-500">{{ $order->user?->email ?? '—' }}</span></td><td class="px-5 py-4">{{ $order->items->sum('quantity') }}</td><td class="px-5 py-4">${{ number_format($order->total, 2) }}</td><td class="px-5 py-4"><span class="block text-xs text-slate-500">{{ __('shop.checkout.methods.'.$order->payment_method.'.display') }}</span><span class="mt-1 inline-flex rounded-full px-3 py-1 text-xs {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : ($order->payment_status === 'failed' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ __('admin.orders.'.$order->payment_status) }}</span></td><td class="px-5 py-4"><span class="rounded-full {{ $order->status === 'completed' ? 'bg-emerald-50 text-emerald-700' : ($order->status === 'cancelled' ? 'bg-red-50 text-red-700' : ($order->status === 'shipped' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-700')) }} px-3 py-1 text-xs">{{ __('admin.orders.'.($order->status === 'preparing' ? 'processing' : $order->status)) }}</span></td><td class="px-5 py-4 text-slate-500">{{ $order->created_at?->format('M d, Y') }}</td><td class="px-5 py-4"><a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-emerald-700">{{ __('admin.common.details') }}</a></td></tr>@empty<tr><td colspan="8" class="px-5 py-12 text-center text-slate-500">{{ __('admin.orders.empty') }}</td></tr>@endforelse
    </tbody></table></div>
    <div class="p-5">{{ $orders->links() }}</div>
</div>
@endsection
