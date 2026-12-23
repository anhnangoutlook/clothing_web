@extends('backend.layouts.app')

@section('title', __('admin.dashboard.title'))
@section('heading', __('admin.dashboard.heading'))

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
    @foreach ([[__('admin.dashboard.gross_revenue'), \App\Support\CurrencyFormatter::format($grossRevenue)], [__('admin.dashboard.net_revenue'), \App\Support\CurrencyFormatter::format($netRevenue)], [__('admin.dashboard.total_orders'), number_format($totalOrders)], [__('admin.dashboard.total_products'), number_format($totalProducts)], [__('admin.dashboard.active_customers'), number_format($activeCustomers)], [__('admin.dashboard.pending_returns'), number_format($pendingReturns)]] as [$label, $value])
        <article class="admin-kpi-card rounded-2xl p-5">
            <p class="admin-kpi-label text-sm font-medium">{{ $label }}</p>
            <p class="admin-kpi-value mt-3 text-2xl font-bold sm:text-3xl" data-kpi-countup>{{ $value }}</p>
        </article>
    @endforeach
</div>
@php($dateFilterActive = request()->filled('from') || request()->filled('to'))
<form method="GET" action="{{ route('admin.reports.orders.export') }}" class="mt-6 flex flex-col gap-4 rounded-2xl border {{ $dateFilterActive ? 'border-emerald-200' : 'border-slate-200' }} bg-white p-4 shadow-sm sm:flex-row sm:items-end sm:p-5">
    <div class="grid min-w-0 flex-1 gap-3 sm:grid-cols-2">
        <div class="min-w-0">
            <label for="dashboard-from" class="mb-1.5 block text-xs font-semibold text-slate-600">{{ __('admin.common.from') }}</label>
            <input id="dashboard-from" type="date" name="from" value="{{ old('from', request('from')) }}" class="w-full rounded-xl border {{ request()->filled('from') ? 'border-emerald-300' : 'border-slate-200' }} bg-white px-3 py-2.5 text-sm text-slate-700 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
        </div>
        <div class="min-w-0">
            <label for="dashboard-to" class="mb-1.5 block text-xs font-semibold text-slate-600">{{ __('admin.common.to') }}</label>
            <input id="dashboard-to" type="date" name="to" value="{{ old('to', request('to')) }}" class="w-full rounded-xl border {{ request()->filled('to') ? 'border-emerald-300' : 'border-slate-200' }} bg-white px-3 py-2.5 text-sm text-slate-700 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
        </div>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-3 sm:justify-end">
        @if ($dateFilterActive)
            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                {{ __('admin.common.active') }}
            </span>
        @endif
        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-500/20 sm:w-auto">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3"/></svg>
            {{ __('admin.common.export_csv') }}
        </button>
    </div>
</form>
<div class="mt-6 grid gap-6 xl:grid-cols-[1.7fr_1fr]">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">{{ __('admin.dashboard.revenue_trend') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('admin.dashboard.paid_revenue_14_days') }}</p>
            </div>
            <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ __('admin.dashboard.days', ['count' => 14]) }}</span>
        </div>
        <div class="relative mt-5 h-72 min-w-0">
            <canvas id="sales-chart" class="h-full w-full" role="img" aria-label="{{ __('admin.dashboard.revenue_trend') }}"></canvas>
        </div>
    </section>
    <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-lg font-semibold text-slate-900">{{ __('admin.dashboard.team_activity') }}</h2>
            <a href="{{ route('admin.logs.index') }}" class="shrink-0 text-xs font-semibold text-emerald-700 hover:text-emerald-900">{{ __('app.actions.view_all') }}</a>
        </div>
        <div class="mt-4 divide-y divide-slate-100">
            @forelse ($activity as $item)
                @php($activityDetail = trim((string) $item->detail))
                <div class="flex min-w-0 gap-3 py-4 first:pt-1">
                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    <div class="min-w-0 flex-1">
                        <p class="break-words text-sm font-semibold text-slate-800">
                            {{ $item->user?->name ?? __('admin.common.system') }}
                            <span class="font-normal text-slate-500">{{ \Illuminate\Support\Str::headline($item->action) }}</span>
                        </p>
                        @if ($activityDetail !== '')
                            @if (mb_strlen($activityDetail) > 120)
                                <details class="admin-activity-detail group mt-1.5">
                                    <summary class="flex items-start justify-between gap-2 text-xs leading-5 text-slate-500">
                                        <span class="min-w-0 break-words">{{ \Illuminate\Support\Str::limit($activityDetail, 120) }}</span>
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                                    </summary>
                                    <p class="mt-2 whitespace-pre-wrap break-words rounded-lg bg-slate-50 p-3 text-xs leading-5 text-slate-600">{{ $activityDetail }}</p>
                                </details>
                            @else
                                <p class="mt-1.5 whitespace-pre-wrap break-words text-xs leading-5 text-slate-500">{{ $activityDetail }}</p>
                            @endif
                        @endif
                        <p class="mt-1.5 text-[11px] text-slate-400">{{ $item->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-500">{{ __('admin.dashboard.activity_empty') }}</p>
            @endforelse
        </div>
    </section>
</div>
<section class="mt-6 grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
    <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div><h2 class="text-lg font-semibold">{{ __('admin.dashboard.payment_methods') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.dashboard.payment_methods_help') }}</p></div>
        <div class="mx-auto mt-5 h-56 max-w-64"><canvas id="payment-methods-chart" class="h-full w-full"></canvas></div>
        <div class="mt-4 grid gap-2">
            @foreach ($paymentMethods as $method)
                <div class="flex items-center justify-between gap-3 text-sm"><span class="font-medium">{{ $method['label'] }} <span class="text-slate-500">({{ trans_choice('admin.dashboard.order_count', $method['count'], ['count' => number_format($method['count'])]) }})</span></span><span class="shrink-0 text-slate-600">${{ number_format($method['total'], 2) }}</span></div>
            @endforeach
        </div>
    </article>
    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="px-5 py-5 sm:px-7"><h2 class="text-lg font-semibold">{{ __('admin.dashboard.top_selling') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.dashboard.best_sellers_paid_units') }}</p></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[480px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">{{ __('admin.dashboard.product') }}</th><th class="px-5 py-3">{{ __('admin.dashboard.units_sold') }}</th><th class="px-5 py-3">{{ __('admin.dashboard.revenue') }}</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse ($topSellingProducts as $product)
                <tr><td class="px-5 py-4 font-medium">{{ $product->product_name }}</td><td class="px-5 py-4">{{ number_format($product->units_sold) }}</td><td class="px-5 py-4">${{ number_format($product->revenue, 2) }}</td></tr>
            @empty
                <tr><td colspan="3" class="px-5 py-10 text-center text-slate-500">{{ __('admin.dashboard.sales_empty') }}</td></tr>
            @endforelse
        </tbody></table></div>
    </article>
</section>
<section class="mt-6 grid gap-6 xl:grid-cols-[1.3fr_1fr]">
    <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <h2 class="font-semibold">{{ __('admin.dashboard.marketing_signals') }}</h2>
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
            @foreach ($marketingSignals as $signal)
                <div class="rounded-xl bg-slate-50 p-3"><p class="text-xs text-slate-500">{{ $signal['label'] }}</p><p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($signal['count']) }}</p></div>
            @endforeach
        </div>
        <h3 class="mt-5 text-sm font-semibold">{{ __('admin.dashboard.recent_searches') }}</h3>
        <div class="mt-2 flex flex-wrap gap-2">
            @forelse ($recentSearches as $search)
                <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs text-slate-600">{{ $search }}</span>
            @empty
                <p class="text-sm text-slate-500">{{ __('admin.dashboard.searches_empty') }}</p>
            @endforelse
        </div>
    </article>
    <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <h2 class="font-semibold">{{ __('admin.dashboard.most_viewed') }}</h2>
        <ol class="mt-4 divide-y divide-slate-100">
            @forelse ($topViewedProducts as $item)
                <li class="flex items-center justify-between gap-3 py-3 first:pt-0"><span class="min-w-0 truncate text-sm font-medium">{{ $item['product']->name }}</span><span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ __('admin.dashboard.view_count', ['count' => number_format($item['views'])]) }}</span></li>
            @empty
                <li class="py-3 text-sm text-slate-500">{{ __('admin.dashboard.views_empty') }}</li>
            @endforelse
        </ol>
    </article>
</section>
<section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-3 p-5 sm:p-7"><div><h2 class="text-lg font-semibold">{{ __('admin.dashboard.recent_orders') }}</h2><p class="text-sm text-slate-500">{{ __('admin.dashboard.latest_activity') }}</p></div><a href="{{ route('admin.orders.index') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ __('admin.dashboard.view_all_orders') }}</a></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[780px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">{{ __('admin.dashboard.order') }}</th><th class="px-5 py-3">{{ __('admin.dashboard.customer') }}</th><th class="px-5 py-3">{{ __('admin.dashboard.items') }}</th><th class="px-5 py-3">{{ __('admin.orders.total') }}</th><th class="px-5 py-3">{{ __('admin.dashboard.payment') }}</th><th class="px-5 py-3">{{ __('admin.orders.status') }}</th><th class="px-5 py-3"></th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse ($orders as $order)<tr><td class="px-5 py-4 font-semibold">#{{ $order->order_number }}</td><td class="px-5 py-4">{{ $order->user?->name ?? __('admin.common.guest') }}</td><td class="px-5 py-4">{{ $order->items->sum('quantity') }}</td><td class="px-5 py-4">${{ number_format($order->total, 2) }}</td><td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ __('admin.orders.'.$order->payment_status) }}</span></td><td class="px-5 py-4"><span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-700">{{ __('admin.orders.'.($order->status === 'preparing' ? 'processing' : $order->status)) }}</span></td><td class="px-5 py-4"><a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-emerald-700">{{ __('admin.common.details') }}</a></td></tr>@empty<tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">{{ __('admin.dashboard.orders_empty') }}</td></tr>@endforelse
    </tbody></table></div>
</section>
<section class="mt-6 overflow-hidden rounded-2xl border border-amber-200 bg-white">
    <div class="border-b border-amber-100 px-5 py-5 sm:px-7"><h2 class="text-lg font-semibold">{{ __('admin.dashboard.low_stock') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.dashboard.low_stock_help') }}</p></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[640px] text-left text-sm"><thead class="bg-amber-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">{{ __('admin.dashboard.product') }}</th><th class="px-5 py-3">{{ __('admin.dashboard.variant') }}</th><th class="px-5 py-3">{{ __('admin.dashboard.sku') }}</th><th class="px-5 py-3">{{ __('admin.dashboard.stock') }}</th><th class="px-5 py-3">{{ __('admin.orders.status') }}</th><th class="px-5 py-3"></th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse ($lowStockItems as $item)<tr><td class="px-5 py-4 font-medium">{{ $item['product_name'] }}</td><td class="px-5 py-4 text-slate-500">{{ $item['variant'] ?? '—' }}</td><td class="px-5 py-4 text-slate-500">{{ $item['product']?->sku ?? '—' }}</td><td class="px-5 py-4"><span class="rounded-full px-3 py-1 font-semibold {{ $item['stock'] === 0 ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700' }}">{{ $item['stock'] }}</span></td><td class="px-5 py-4"><span class="font-semibold {{ $item['stock'] === 0 ? 'text-red-700' : 'text-amber-700' }}">{{ $item['stock'] === 0 ? __('admin.dashboard.out_of_stock') : __('admin.dashboard.low_stock_status') }}</span></td><td class="px-5 py-4">@if ($item['product'])<a href="{{ route('admin.products.edit', $item['product']) }}" class="font-semibold text-emerald-700">{{ __('admin.layout.manage') }}</a>@endif</td></tr>@empty<tr><td colspan="6" class="px-5 py-8 text-center text-slate-500">{{ __('admin.dashboard.stock_empty') }}</td></tr>@endforelse
    </tbody></table></div>
</section>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.querySelectorAll('[data-kpi-countup]').forEach((counter) => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const finalText = counter.textContent.trim();
    const match = finalText.match(/-?[\d,]+(?:\.\d+)?/);
    if (!match) {
        return;
    }

    const target = Number(match[0].replace(/,/g, ''));
    const prefix = finalText.slice(0, match.index);
    const suffix = finalText.slice(match.index + match[0].length);
    const decimals = match[0].match(/\.(\d+)$/)?.[1].length ?? 0;
    const formatter = new Intl.NumberFormat('en-US', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    });
    const startTime = performance.now();

    const updateCounter = (timestamp) => {
        const progress = Math.min((timestamp - startTime) / 600, 1);
        const easedProgress = 1 - Math.pow(1 - progress, 3);
        counter.textContent = `${prefix}${formatter.format(target * easedProgress)}${suffix}`;

        if (progress < 1) {
            window.requestAnimationFrame(updateCounter);
        } else {
            counter.textContent = finalText;
        }
    };

    window.requestAnimationFrame(updateCounter);
});

const canvas = document.getElementById('sales-chart');
if (canvas && window.Chart) {
    const sales = @json($salesByDay);
    const currencyFormatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: sales.map((day) => day.label),
            datasets: [{
                label: 'Revenue',
                data: sales.map((day) => day.total),
                borderColor: '#059669',
                backgroundColor: 'rgba(16, 185, 129, 0.12)',
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointRadius: 2.5,
                pointHoverRadius: 5,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#059669',
                pointBorderWidth: 2,
            }],
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            interaction: { intersect: false, mode: 'index' },
            layout: { padding: { top: 8, right: 12, bottom: 0, left: 4 } },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#e2e8f0',
                    bodyColor: '#ffffff',
                    padding: 10,
                    displayColors: false,
                    callbacks: {
                        label: (context) => currencyFormatter.format(Number(context.parsed.y)),
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { color: '#64748b', maxRotation: 0, autoSkip: true, padding: 8 },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#e2e8f0', drawTicks: false },
                    border: { display: false },
                    afterFit: (scale) => { scale.width = Math.max(scale.width, 72); },
                    ticks: {
                        color: '#64748b',
                        padding: 10,
                        maxTicksLimit: 6,
                        precision: 2,
                        callback: (value) => currencyFormatter.format(Number(value)),
                    },
                },
            },
        },
    });
}

const paymentCanvas = document.getElementById('payment-methods-chart');
if (paymentCanvas && window.Chart) {
    const methods = @json($paymentMethods);
    new Chart(paymentCanvas, {
        type: 'doughnut',
        data: {
            labels: methods.map((method) => method.label),
            datasets: [{
                data: methods.map((method) => method.count),
                backgroundColor: ['#059669', '#0ea5e9', '#f59e0b', '#8b5cf6'],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 6,
            }],
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            cutout: '68%',
            plugins: {
                legend: { position: 'bottom', labels: { color: '#475569', usePointStyle: true, padding: 16 } },
                tooltip: { callbacks: { label: (context) => `${context.label}: ${context.parsed} orders` } },
            },
        },
    });
}
</script>
@endsection
