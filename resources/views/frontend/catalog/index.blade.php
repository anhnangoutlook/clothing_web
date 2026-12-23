@extends('frontend.layouts.master')

@section('title', __('shop.catalog.title').' — Fashion')

@section('content')
<style>
    .category-menu-grid {
        display: grid;
        grid-template-columns: repeat(5, 150px);
        justify-content: space-between;
        row-gap: 20px;
        column-gap: 16px;
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
    }

    .category-menu-card {
        position: relative;
        display: flex;
        width: 150px;
        flex-direction: column;
        align-items: center;
    }

    .category-menu-card > a {
        display: flex;
        width: 100%;
        flex-direction: column;
        align-items: center;
    }

    .category-menu-follow {
        position: absolute;
        top: 8px;
        right: 8px;
        z-index: 2;
    }

    .category-menu-image {
        width: 150px;
        height: 150px;
        overflow: hidden;
        border-radius: 10px;
        background: #f3f4f6;
    }

    .category-menu-image img {
        display: block;
        width: 150px;
        height: 150px;
        border-radius: 10px;
        object-fit: cover;
    }

    .category-menu-image > div {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 150px;
        height: 150px;
        border-radius: 10px;
    }

    .category-menu-name {
        display: block;
        width: 100%;
        margin-top: 8px;
        font-size: 14px;
        text-align: center;
    }

    @media (max-width: 900px) {
        .category-menu-grid {
            grid-template-columns: repeat(auto-fit, 150px);
            justify-content: center;
        }
    }
</style>
<section class="mx-auto max-w-[1440px] px-5 py-12 lg:px-10" x-data="{ filtersOpen: false, activeGender: @js(in_array(request('gender'), ['men', 'women'], true) ? request('gender') : null) }">
    <div class="mb-9">
        <p class="text-xs font-bold uppercase tracking-[.25em] text-orange-600">{{ __('shop.catalog.eyebrow') }}</p>
        <h1 class="mt-2 text-4xl font-semibold tracking-tight">{{ __('shop.catalog.title') }}</h1>
    </div>
    <div class="relative mb-7 flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-5" @mouseleave="activeGender = null">
        <nav class="flex gap-5 text-sm font-medium">
            <a href="{{ route('catalog.index') }}" data-ajax-filter-link class="border-b-2 border-orange-500 pb-2">{{ __('shop.catalog.all_products') }}</a>
            <button type="button" data-ajax-gender="men" @mouseenter="activeGender = 'men'" @focus="activeGender = 'men'" @click="activeGender = 'men'" :aria-expanded="activeGender === 'men'" :class="activeGender === 'men' ? 'border-orange-500 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-900'" class="border-b-2 pb-2">{{ __('shop.catalog.men') }}</button>
            <button type="button" data-ajax-gender="women" @mouseenter="activeGender = 'women'" @focus="activeGender = 'women'" @click="activeGender = 'women'" :aria-expanded="activeGender === 'women'" :class="activeGender === 'women' ? 'border-orange-500 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-900'" class="border-b-2 pb-2">{{ __('shop.catalog.women') }}</button>
        </nav>
        <div class="flex flex-wrap gap-2">
            <form method="GET" action="{{ route('catalog.index') }}" data-ajax-filter-form class="flex items-center gap-2">
                <input type="hidden" name="gender" value="{{ request('gender') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <div class="relative">
                    <img src="{{ asset('img/search.svg') }}" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 object-contain" alt="" aria-hidden="true">
                    <input type="search" name="search" value="{{ request('search') }}" maxlength="80" data-live-search data-search-url="{{ url('/api/search-products') }}" aria-controls="catalog-live-search-results" aria-expanded="false" placeholder="{{ __('shop.catalog.search_placeholder') }}" class="w-48 rounded-full border border-slate-200 py-2 pl-10 pr-4 text-sm outline-none focus:border-orange-400">
                    <div id="catalog-live-search-results" data-live-search-results role="listbox" hidden class="live-search-results absolute left-0 right-0 top-full z-50 mt-2"></div>
                </div>
                <select name="sort" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm"><option value="">{{ __('shop.catalog.sort_by') }}</option><option value="price_low" @selected(request('sort') === 'price_low')>{{ __('shop.catalog.price_low') }}</option><option value="price_high" @selected(request('sort') === 'price_high')>{{ __('shop.catalog.price_high') }}</option></select>
                <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ __('app.actions.search') }}</button>
            </form>
            <button type="button" @click="filtersOpen = !filtersOpen" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold"><img src="{{ asset('img/filter-solid.svg') }}" class="h-4 w-4 object-contain" alt="" aria-hidden="true">{{ __('shop.catalog.filter') }}</button>
        </div>
        <div x-cloak x-show="activeGender !== null" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="category-menu-panel absolute left-0 right-0 top-full z-30 border-b border-slate-100 bg-white px-5 py-6 shadow-xl sm:px-8">
            @foreach ([['gender' => 'men', 'categories' => $menCategories], ['gender' => 'women', 'categories' => $womenCategories]] as $categoryGroup)
                <div x-cloak x-show="activeGender === '{{ $categoryGroup['gender'] }}'" class="category-menu-grid">
                    @foreach ($categoryGroup['categories'] as $category)
                        <div class="category-menu-card group">
                            <a href="{{ route('catalog.index', ['category' => $category->slug, 'gender' => $category->gender]) }}" data-ajax-filter-link>
                                <div class="category-menu-image">
                                    @php($categoryImage = $category->image_url ?: $category->image)
                                    @if ($categoryImage)
                                        <img src="{{ str_starts_with($categoryImage, 'http') ? $categoryImage : asset('storage/'.$categoryImage) }}" alt="{{ $category->name }}" class="transition duration-300 group-hover:scale-105">
                                    @else
                                        <div class="flex h-full items-center justify-center bg-gradient-to-br from-slate-100 to-slate-300 text-sm text-slate-500">{{ $category->name }}</div>
                                    @endif
                                </div>
                                <span class="category-menu-name font-medium text-slate-800">{{ $category->name }}</span>
                            </a>
                            @auth
                                <button
                                    type="button"
                                    data-follow-toggle
                                    data-follow-url="{{ route('profile.following.toggle') }}"
                                    data-followable-type="category"
                                    data-followable-id="{{ $category->getKey() }}"
                                    aria-pressed="{{ in_array((int) $category->getKey(), $followedCategoryIds, true) ? 'true' : 'false' }}"
                                    class="category-menu-follow rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-semibold text-slate-800 shadow-md transition hover:bg-orange-50"
                                >{{ in_array((int) $category->getKey(), $followedCategoryIds, true) ? __('shop.catalog.following') : __('shop.catalog.follow') }}</button>
                            @endauth
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    <form x-cloak x-show="filtersOpen" x-transition method="GET" action="{{ route('catalog.index') }}" data-ajax-filter-form class="mb-8 grid gap-8 rounded-2xl bg-slate-50 p-6 md:grid-cols-3">
        <input type="hidden" name="search" value="{{ request('search') }}">
        <input type="hidden" name="sort" value="{{ request('sort') }}">
        <input type="hidden" name="gender" value="{{ request('gender') }}">
        <input type="hidden" name="category" value="{{ request('category') }}">
        <div><h3 class="mb-4 text-sm font-semibold">{{ __('shop.catalog.size') }}</h3><div class="grid grid-cols-4 gap-2">@foreach (['XXS','XS','S','M','L','XL','XXL','3XL','4XL','2X','S-M','L-XL'] as $size)<label><input class="peer sr-only" type="checkbox" name="size[]" value="{{ $size }}" @checked(in_array($size, (array) request('size', [])))><span class="block cursor-pointer rounded-lg border border-slate-200 bg-white px-2 py-2 text-center text-xs peer-checked:border-orange-500 peer-checked:bg-orange-50">{{ $size }}</span></label>@endforeach</div></div>
        <div><h3 class="mb-4 text-sm font-semibold">{{ __('shop.catalog.color') }}</h3><div class="flex flex-wrap gap-2">@foreach (['Black','Brown','White','Navy','Green','Orange','Pink','Gray'] as $color)<label><input class="peer sr-only" type="checkbox" name="color[]" value="{{ $color }}" @checked(in_array($color, (array) request('color', [])))><span class="flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-xs peer-checked:border-orange-500"><i class="h-3 w-3 rounded-full border border-slate-200" style="background: {{ strtolower($color) }}"></i>{{ __('shop.colors.'.$color) }}</span></label>@endforeach</div></div>
        <div><h3 class="mb-4 text-sm font-semibold">{{ __('shop.catalog.price_range') }}</h3><div class="flex gap-3"><label class="text-xs text-slate-500">{{ __('shop.catalog.min') }}<input type="number" min="0" name="min_price" value="{{ request('min_price', 0) }}" class="mt-2 w-full rounded-lg border border-slate-200 p-2 text-sm"></label><label class="text-xs text-slate-500">{{ __('shop.catalog.max') }}<input type="number" min="0" name="max_price" value="{{ request('max_price') }}" class="mt-2 w-full rounded-lg border border-slate-200 p-2 text-sm" placeholder="{{ __('shop.catalog.any') }}"></label></div><button class="mt-4 rounded-full bg-orange-500 px-5 py-2 text-sm font-semibold text-white">{{ __('shop.catalog.apply_filters') }}</button></div>
    </form>
    @include('frontend.catalog._results', ['products' => $products])
</section>
@endsection
