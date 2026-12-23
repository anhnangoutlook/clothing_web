@extends('frontend.layouts.master')

@section('title', 'Local offers')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="rounded-3xl bg-slate-900 p-6 text-white sm:p-9">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-300">Offers near you</p>
            <h1 class="mt-2 text-3xl font-bold">Local offers, with your permission</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-300">Choose a region for a contextual check. Approximate browser location is optional, used only for this check, and is not stored.</p>
        </div>

        @if (session('claim_code'))
            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-900">
                <p class="font-semibold">{{ session('success') }}</p>
                <p class="mt-2 text-2xl font-bold tracking-widest">{{ session('claim_code') }}</p>
                <p class="mt-1 text-sm">Expires after the claim period. Present it at the listed store.</p>
            </div>
        @endif
        @if ($locationNotice)
            <p class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">{{ $locationNotice }} <a class="font-semibold underline" href="{{ route('privacy.preferences') }}">Privacy preferences</a></p>
        @endif
        @error('offer')<p class="mt-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ $message }}</p>@enderror
        @error('location')<p class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">{{ $message }}</p>@enderror

        <form id="local-location-form" method="POST" action="{{ route('local-offers.check') }}" class="mt-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 sm:flex-row sm:items-end">
            @csrf
            <label class="flex-1 text-sm font-medium text-slate-700">Region
                <select name="region" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3">
                    <option value="">Choose a region</option>
                    @foreach ($regions as $availableRegion)
                        <option value="{{ $availableRegion }}" @selected($region === $availableRegion)>{{ $availableRegion }}</option>
                    @endforeach
                </select>
            </label>
            <input type="hidden" name="latitude" id="local-latitude" value="{{ $latitude }}">
            <input type="hidden" name="longitude" id="local-longitude" value="{{ $longitude }}">
            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white">Check region</button>
            @if ($canUsePreciseLocation)
                <button type="button" id="use-location" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700">Use approximate location once</button>
            @else
                <a href="{{ route('privacy.preferences') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-700">Enable location permission</a>
            @endif
            <p id="location-error" class="hidden text-sm text-rose-700 sm:basis-full"></p>
        </form>

        @if ($availableOffers->isEmpty() && $offers->isNotEmpty())
            <p class="mt-6 rounded-xl bg-slate-50 p-4 text-sm text-slate-600">No offer is available for this region or time. Choose another region or browse the regular <a class="font-semibold underline" href="{{ route('catalog.index') }}">store collection</a>.</p>
        @endif

        <div class="mt-7 grid gap-5 md:grid-cols-2">
            @forelse ($offers as $item)
                @php($offer = $item['offer'])
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">{{ $offer->title }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $offer->store->name }} · {{ $offer->store->region }}</p>
                        </div>
                        <span class="rounded-full bg-orange-50 px-3 py-1 text-sm font-bold text-orange-800">
                            {{ $offer->offer_type === 'percent' ? number_format((float) $offer->offer_value, 0).'%' : '$'.number_format((float) $offer->offer_value, 2) }}
                        </span>
                    </div>
                    <p class="mt-4 text-sm leading-6 text-slate-700">{{ $offer->description }}</p>
                    <p class="mt-3 text-xs text-slate-500">Valid {{ $offer->starts_at->timezone($offer->store->timezone)->format('M j, g:i A') }}–{{ $offer->ends_at->timezone($offer->store->timezone)->format('M j, g:i A') }} · Store hours {{ $offer->store->opens_at ?? 'not limited' }}–{{ $offer->store->closes_at ?? 'not limited' }}</p>

                    @if ($item['available'])
                        <form method="POST" action="{{ route('local-offers.redeem', $offer) }}" class="mt-5">
                            @csrf
                            <input type="hidden" name="region" value="{{ $region }}">
                            <input type="hidden" name="latitude" value="{{ $latitude }}">
                            <input type="hidden" name="longitude" value="{{ $longitude }}">
                            <button class="rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-700">Claim offer</button>
                        </form>
                    @else
                        <p class="mt-5 rounded-xl bg-slate-50 p-3 text-sm text-slate-600">{{ $item['reason'] }}</p>
                    @endif
                </article>
            @empty
                <p class="rounded-xl bg-slate-50 p-5 text-sm text-slate-600">No local offers have been published. Browse the regular <a class="font-semibold underline" href="{{ route('catalog.index') }}">store collection</a>.</p>
            @endforelse
        </div>

        @if ($availableOffers->isNotEmpty())
            <aside class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                <h2 class="font-semibold text-emerald-950">Other available offers</h2>
                <ul class="mt-3 grid gap-2 text-sm text-emerald-900 sm:grid-cols-2">
                    @foreach ($availableOffers as $item)
                        <li>{{ $item['offer']->title }} — {{ $item['offer']->store->region }}</li>
                    @endforeach
                </ul>
            </aside>
        @endif
    </section>
@endsection

@if ($canUsePreciseLocation)
    @push('scripts')
        <script>
            document.getElementById('use-location')?.addEventListener('click', () => {
                const error = document.getElementById('location-error');
                if (!navigator.geolocation) {
                    error.textContent = 'This browser does not provide approximate location.';
                    error.classList.remove('hidden');
                    return;
                }
                navigator.geolocation.getCurrentPosition((position) => {
                    document.getElementById('local-latitude').value = position.coords.latitude.toFixed(3);
                    document.getElementById('local-longitude').value = position.coords.longitude.toFixed(3);
                    document.getElementById('local-location-form').requestSubmit();
                }, () => {
                    error.textContent = 'Location was not available. Choose a region instead.';
                    error.classList.remove('hidden');
                }, { enableHighAccuracy: false, maximumAge: 60000, timeout: 8000 });
            });
        </script>
    @endpush
@endif
