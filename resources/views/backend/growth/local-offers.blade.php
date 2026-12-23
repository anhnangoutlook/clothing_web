@extends('backend.layouts.master')

@section('title', 'Local offers')
@section('heading', 'Local offers')

@section('content')
    <div class="mx-auto max-w-7xl space-y-7">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><h1 class="text-2xl font-bold text-slate-900">Stores & local offers</h1><p class="mt-1 text-sm text-slate-600">Define coarse regions, geofence radii, local hours, time windows, capacity, and experiment holdouts.</p></div>
            <a href="{{ route('admin.growth.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Guardrail dashboard</a>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-lg font-bold text-slate-900">Add local store</h2>
                <form method="POST" action="{{ route('admin.growth.stores.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf
                    <label class="text-sm font-medium">Name<input name="name" required maxlength="160" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                    <label class="text-sm font-medium">Coarse region<input name="region" required maxlength="120" placeholder="e.g. Phnom Penh" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                    <label class="text-sm font-medium">Latitude (optional)<input type="number" step="any" min="-90" max="90" name="latitude" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                    <label class="text-sm font-medium">Longitude (optional)<input type="number" step="any" min="-180" max="180" name="longitude" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                    <label class="text-sm font-medium">Geofence radius (metres)<input type="number" min="100" max="50000" name="radius_meters" value="5000" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                    <label class="text-sm font-medium">Timezone<input name="timezone" value="Asia/Phnom_Penh" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                    <label class="text-sm font-medium">Opens (daily)<input type="time" name="opens_at" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                    <label class="text-sm font-medium">Closes (daily)<input type="time" name="closes_at" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                    <input type="hidden" name="is_active" value="0"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked class="accent-emerald-600"> Store active</label>
                    <button class="justify-self-start rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white">Save store</button>
                </form>
                <div class="mt-5 divide-y divide-slate-100">
                    @forelse ($stores as $store)
                        <p class="py-2 text-sm"><strong>{{ $store->name }}</strong> · {{ $store->region }} · {{ $store->offers_count }} offers · {{ $store->is_active ? 'active' : 'inactive' }}</p>
                    @empty
                        <p class="py-2 text-sm text-slate-500">No stores configured.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-lg font-bold text-slate-900">Add local offer</h2>
                @if ($stores->isEmpty())
                    <p class="mt-3 text-sm text-amber-800">Create a store before adding an offer.</p>
                @else
                    <form method="POST" action="{{ route('admin.growth.offers.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                        @csrf
                        <label class="text-sm font-medium">Store<select name="local_store_id" required class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2">@foreach ($stores as $store)<option value="{{ $store->id }}">{{ $store->name }} — {{ $store->region }}</option>@endforeach</select></label>
                        <label class="text-sm font-medium">Title<input name="title" required maxlength="160" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                        <label class="text-sm font-medium">Offer type<select name="offer_type" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2"><option value="percent">Percent</option><option value="fixed">Fixed amount</option></select></label>
                        <label class="text-sm font-medium">Value<input type="number" step="0.01" min="0.01" name="offer_value" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                        <label class="text-sm font-medium">Starts at<input type="datetime-local" name="starts_at" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                        <label class="text-sm font-medium">Expires at<input type="datetime-local" name="ends_at" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                        <label class="text-sm font-medium">Claim capacity (optional)<input type="number" min="1" name="stock_limit" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                        <label class="text-sm font-medium">Maximum claims (optional)<input type="number" min="1" name="max_redemptions" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                        <label class="text-sm font-medium">Holdout (0–50%)<input type="number" min="0" max="50" name="holdout_percent" value="0" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                        <label class="text-sm font-medium sm:col-span-2">Details<textarea name="description" rows="3" required maxlength="4000" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></textarea></label>
                        <input type="hidden" name="is_active" value="0"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked class="accent-emerald-600"> Offer active</label>
                        <button class="justify-self-start rounded-xl bg-orange-600 px-5 py-3 text-sm font-semibold text-white">Save offer</button>
                    </form>
                @endif
            </section>
        </div>

        <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Offer status & capacity</h2>
            <div class="mt-4 grid gap-3">
                @forelse ($offers as $offer)
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 p-4">
                        <div><h3 class="font-semibold text-slate-900">{{ $offer->title }} <span class="text-xs font-normal text-slate-500">· {{ $offer->store->name }}</span></h3><p class="mt-1 text-xs text-slate-500">{{ $offer->store->region }} · {{ $offer->starts_at->toDayDateTimeString() }}–{{ $offer->ends_at->toDayDateTimeString() }} · claimed {{ $offer->stock_claimed }}{{ $offer->stock_limit ? '/'.$offer->stock_limit : '' }} · holdout {{ $offer->holdout_percent }}%</p></div>
                        <form method="POST" action="{{ route('admin.growth.offers.toggle', $offer) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $offer->is_active ? 0 : 1 }}"><button class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold">{{ $offer->is_active ? 'Pause' : 'Activate' }}</button></form>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No local offers have been created.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $offers->links() }}</div>
        </section>

        <p class="text-xs leading-5 text-slate-500">Precise browser coordinates are checked only after location consent and are never saved with offers or redemptions. Without consent, shoppers can choose a coarse region or use the general storefront.</p>
    </div>
@endsection
