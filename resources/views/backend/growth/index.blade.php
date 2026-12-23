@extends('backend.layouts.master')

@section('title', 'Growth & privacy')
@section('heading', 'Growth & privacy')

@section('content')
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Governed growth</h1>
                <p class="mt-1 text-sm text-slate-600">Aggregate privacy, quality, margin, and incrementality guardrails for the last 30 days.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.growth.creators') }}" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Creators & referrals</a>
                <a href="{{ route('admin.growth.local-offers') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Local offers</a>
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Margin on known costs</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ $guardrails['margin_rate'] === null ? 'Not available' : $guardrails['margin_rate'].'%' }}</p><p class="mt-1 text-xs text-slate-500">Cost coverage: {{ $guardrails['cost_coverage'] }}%</p></article>
            <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Paid order return rate</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ $guardrails['return_rate'] }}%</p></article>
            <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Growth route error rate</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ $guardrails['error_rate'] }}%</p><p class="mt-1 text-xs text-slate-500">{{ number_format($guardrails['request_count']) }} requests · {{ $guardrails['max_latency'] }}ms max</p></article>
            <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200"><p class="text-sm text-slate-500">Average route latency</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ $guardrails['average_latency'] }}ms</p></article>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="font-bold text-slate-900">Margin inputs</h2>
                <p class="mt-2 text-sm text-slate-600">Net merchandise revenue: ${{ number_format($netRevenue, 2) }} · known unit costs: ${{ number_format($costOfGoods, 2) }}</p>
                <p class="mt-2 text-xs leading-5 text-slate-500">Only paid orders with a recorded unit cost are included. Add optional unit costs to products; order items keep a cost snapshot so historical reporting does not change when product costs are edited.</p>
            </section>
            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="font-bold text-slate-900">Opt-outs by purpose and channel</h2>
                <div class="mt-3 divide-y divide-slate-100">
                    @forelse ($optOuts as $choice)
                        <div class="flex justify-between gap-4 py-2 text-sm"><span class="capitalize text-slate-700">{{ $choice->purpose }} · {{ $choice->channel }}</span><span class="font-semibold text-slate-900">{{ $choice->decisions }}</span></div>
                    @empty
                        <p class="py-3 text-sm text-slate-500">No opt-out changes recorded in this period.</p>
                    @endforelse
                </div>
            </section>
            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="font-bold text-slate-900">Semantic events</h2>
                <p class="mt-1 text-xs text-slate-500">Totals combine consented event records and privacy-preserving aggregate counts.</p>
                <div class="mt-3 divide-y divide-slate-100">
                    @forelse ($eventCounts as $eventName => $eventCount)
                        <div class="flex justify-between gap-4 py-2 text-sm"><span class="text-slate-700">{{ $eventName }}</span><span class="font-semibold text-slate-900">{{ number_format($eventCount) }}</span></div>
                    @empty
                        <p class="py-3 text-sm text-slate-500">No semantic events recorded.</p>
                    @endforelse
                </div>
            </section>
            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="font-bold text-slate-900">Holdout outcomes</h2>
                <p class="mt-1 text-xs text-slate-500">Campaign holdouts default to 0%. Assignment and completed-order outcomes are counted only with analytics permission.</p>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase text-slate-500"><tr><th class="py-2">Campaign</th><th>Group</th><th>Assigned</th><th>Completed orders</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($holdoutGroups as $group)
                                <tr><td class="py-2">{{ $group->campaign_type }} #{{ $group->campaign_id }}</td><td class="capitalize">{{ $group->group_name }}</td><td>{{ $group->assigned }}</td><td>{{ $group->completed_orders }}</td></tr>
                            @empty
                                <tr><td class="py-3 text-slate-500" colspan="4">No holdout assignments in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 xl:col-span-2">
                <h2 class="font-bold text-slate-900">Creator reward ledger</h2>
                <p class="mt-1 text-xs text-slate-500">Rewards remain held until fulfillment and the return window have passed. Payment is a manual ledger action; no transfers are initiated.</p>
                <div class="mt-3 flex flex-wrap gap-3">
                    @forelse ($rewardTotals as $rewardTotal)
                        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-sm capitalize text-slate-700">{{ str_replace('_', ' ', $rewardTotal->status) }}: {{ $rewardTotal->reward_count }} · ${{ number_format((float) $rewardTotal->total_amount, 2) }}</span>
                    @empty
                        <span class="text-sm text-slate-500">No creator rewards recorded.</span>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
