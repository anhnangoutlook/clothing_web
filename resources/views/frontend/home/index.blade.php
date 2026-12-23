@extends('frontend.layouts.master')

@section('title', $storeSettings->get('store_name', 'Fashion').' — '.__('app.layout.storefront_title_default'))

@section('content')
<section id="about" class="mx-auto max-w-[1440px] px-5 lg:px-10">
    <style>
        .flash-sale-strip {
            background: linear-gradient(120deg, #7f1d1d 0%, #b91c1c 48%, #ea580c 100%);
            color: #fff;
        }
        .flash-sale-card {
            overflow: hidden;
            border: 1px solid rgb(255 255 255 / 28%);
            border-radius: 1rem;
            background: rgb(255 255 255 / 96%);
            color: #0f172a;
        }
        .flash-sale-countdown {
            display: inline-flex;
            min-width: 6rem;
            justify-content: center;
            border-radius: 9999px;
            background: #111827;
            padding: 0.35rem 0.75rem;
            color: #fff;
            font-variant-numeric: tabular-nums;
        }
        .flash-sale-image {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .flash-sale-card a.relative:hover .flash-sale-image {
            transform: scale(1.05);
        }
        @media (prefers-reduced-motion: reduce) {
            .flash-sale-image {
                transition: none;
            }
            .flash-sale-card a.relative:hover .flash-sale-image {
                transform: none;
            }
        }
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
            display: flex;
            width: 150px;
            flex-direction: column;
            align-items: center;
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
        .home-hero-carousel {
            position: relative;
            isolation: isolate;
            height: 500px;
            margin-top: 1rem;
            overflow: hidden;
            touch-action: pan-y;
            border-radius: 20px;
            background: transparent;
        }
        .home-hero-slide {
            position: absolute;
            inset: 0;
            isolation: isolate;
            display: flex;
            align-items: flex-end;
            padding: clamp(2rem, 7vw, 6rem);
            visibility: hidden;
            pointer-events: none;
            transform: translateX(-100%);
            transition: transform 800ms cubic-bezier(0.22, 0.61, 0.36, 1), visibility 800ms ease;
        }
        .home-hero-slide.is-active {
            z-index: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateX(0);
        }
        .home-hero-slide.is-entering {
            z-index: 2;
            visibility: visible;
            pointer-events: none;
            transform: translateX(-100%);
        }
        .home-hero-slide.is-entering.is-active {
            z-index: 2;
            transform: translateX(0);
        }
        .home-hero-slide.is-exiting {
            z-index: 1;
            visibility: visible;
            pointer-events: none;
            transform: translateX(100%);
        }
        .home-hero-slide img {
            position: absolute;
            z-index: -1;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: none;
        }
        .home-hero-copy {
            width: min(100%, 38rem);
            color: #fff;
            filter: none;
            text-shadow: none;
        }
        .home-hero-copy > * {
            opacity: 1;
            transform: none;
        }
        .home-hero-eyebrow {
            margin: 0;
            color: #fed7aa;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
        }
        .home-hero-title {
            margin: 1rem 0 0;
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            font-weight: 600;
            letter-spacing: -0.035em;
            line-height: 1.05;
        }
        .home-hero-subtitle {
            max-width: 31rem;
            margin: 1.25rem 0 0;
            color: rgb(255 255 255 / 88%);
            font-size: clamp(0.95rem, 1.5vw, 1.1rem);
            line-height: 1.7;
        }
        .home-hero-dot:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 3px;
        }
        .home-hero-pagination {
            position: absolute;
            z-index: 2;
            right: 0;
            bottom: 1.25rem;
            left: 0;
            display: flex;
            justify-content: center;
            gap: 0.65rem;
        }
        .home-hero-dot {
            width: 1.5rem;
            height: 0.25rem;
            padding: 0;
            border: 0;
            border-radius: 9999px;
            background: rgb(255 255 255 / 45%);
            cursor: pointer;
            transition: width 300ms ease, background-color 300ms ease;
        }
        .home-hero-dot.is-active {
            width: 2.75rem;
            background: #fff;
        }
        @media (max-width: 640px) {
            .home-hero-carousel {
                height: 360px;
                border-radius: 20px;
            }
            .home-hero-slide {
                padding: 1.5rem;
            }
            .home-hero-title {
                font-size: clamp(2rem, 8vw, 2.5rem);
            }
            .home-hero-subtitle {
                margin-top: 1rem;
                font-size: 0.875rem;
                line-height: 1.5;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .home-hero-slide,
            .home-hero-dot,
            .home-hero-slide img {
                transition: none;
            }
            .home-hero-copy > * {
                opacity: 1;
                transform: none;
                animation: none !important;
            }
        }
    </style>
    @php
        $heroSlides = $banners->isNotEmpty()
            ? $banners->map(fn ($banner) => [
                'eyebrow' => $banner->eyebrow,
                'title' => $banner->title,
                'subtitle' => $banner->subtitle,
                'link_url' => $banner->link_url,
                'image_url' => $banner->image_url,
            ])->all()
            : [
                [
                    'eyebrow' => __('shop.home.default_eyebrow'),
                    'title' => __('shop.home.default_title'),
                    'subtitle' => __('shop.home.default_subtitle'),
                    'link_url' => route('catalog.index'),
                    'image_url' => 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=2400&q=85',
                ],
                [
                    'eyebrow' => __('shop.home.mens_eyebrow'),
                    'title' => __('shop.home.mens_title'),
                    'subtitle' => __('shop.home.mens_subtitle'),
                    'link_url' => route('catalog.index', ['gender' => 'men']),
                    'image_url' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=2400&q=85',
                ],
                [
                    'eyebrow' => __('shop.home.womens_eyebrow'),
                    'title' => __('shop.home.womens_title'),
                    'subtitle' => __('shop.home.womens_subtitle'),
                    'link_url' => route('catalog.index', ['gender' => 'women']),
                    'image_url' => 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=2400&q=85',
                ],
            ];
    @endphp
    <div class="home-hero-carousel" data-hero-carousel role="region" aria-roledescription="carousel" aria-label="{{ __('shop.home.featured_collections') }}">
        @foreach ($heroSlides as $index => $slide)
            <article class="home-hero-slide {{ $index === 0 ? 'is-active' : '' }}" data-hero-slide aria-hidden="{{ $index === 0 ? 'false' : 'true' }}" aria-roledescription="slide" aria-label="{{ $index + 1 }} of {{ count($heroSlides) }}">
                <img src="{{ str_starts_with($slide['image_url'], 'http') ? $slide['image_url'] : asset('storage/'.$slide['image_url']) }}" alt="" @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                <div class="home-hero-copy">
                    @if ($slide['eyebrow'])<p class="home-hero-eyebrow">{{ $slide['eyebrow'] }}</p>@endif
                    @if ($index === 0)<h1 class="home-hero-title">{{ $slide['title'] }}</h1>@else<h2 class="home-hero-title">{{ $slide['title'] }}</h2>@endif
                    @if ($slide['subtitle'])<p class="home-hero-subtitle">{{ $slide['subtitle'] }}</p>@endif
                </div>
            </article>
        @endforeach
        <div class="home-hero-pagination" aria-label="{{ __('shop.home.choose_slide') }}">
            @foreach ($heroSlides as $index => $slide)<button type="button" class="home-hero-dot {{ $index === 0 ? 'is-active' : '' }}" data-hero-dot="{{ $index }}" aria-label="{{ __('shop.home.show_slide', ['number' => $index + 1]) }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}"></button>@endforeach
        </div>
    </div>
    <script>
        (() => {
            const carousel = document.querySelector('[data-hero-carousel]');
            if (!carousel) {
                return;
            }

            const slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));
            const dots = Array.from(carousel.querySelectorAll('[data-hero-dot]'));
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let activeIndex = 0;
            let timer = null;
            let isHovered = false;
            let isDragging = false;
            let pointerStartX = null;
            let activePointerId = null;

            const stopAutoplay = () => {
                window.clearInterval(timer);
                timer = null;
            };

            const startAutoplay = () => {
                if (prefersReducedMotion || isHovered || isDragging || timer !== null) {
                    return;
                }

                timer = window.setInterval(() => {
                    showSlide(activeIndex + 1);
                }, 4500);
            };

            const updateAutoplay = () => {
                if (isHovered || isDragging || prefersReducedMotion) {
                    stopAutoplay();
                    return;
                }

                startAutoplay();
            };

            const showSlide = (index) => {
                activeIndex = (index + slides.length) % slides.length;
                slides.forEach((slide, slideIndex) => {
                    const isActive = slideIndex === activeIndex;
                    slide.classList.toggle('is-active', isActive);
                    slide.setAttribute('aria-hidden', String(!isActive));
                });
                dots.forEach((dot, dotIndex) => {
                    const isActive = dotIndex === activeIndex;
                    dot.classList.toggle('is-active', isActive);
                    dot.setAttribute('aria-current', String(isActive));
                });
            };

            const selectSlide = (index) => {
                showSlide(index);
                stopAutoplay();
                updateAutoplay();
            };

            dots.forEach((dot) => {
                dot.addEventListener('click', () => selectSlide(Number(dot.dataset.heroDot)));
            });
            carousel.addEventListener('pointerdown', (event) => {
                if (event.target.closest('a, button')) {
                    return;
                }

                pointerStartX = event.clientX;
                activePointerId = event.pointerId;
                isDragging = true;
                carousel.setPointerCapture(event.pointerId);
                stopAutoplay();
            });
            carousel.addEventListener('pointerup', (event) => {
                if (pointerStartX === null || event.pointerId !== activePointerId) {
                    return;
                }

                const distance = event.clientX - pointerStartX;
                pointerStartX = null;
                activePointerId = null;
                isDragging = false;
                if (Math.abs(distance) >= 50) {
                    selectSlide(activeIndex + (distance < 0 ? 1 : -1));
                } else {
                    updateAutoplay();
                }
            });
            carousel.addEventListener('pointercancel', () => {
                pointerStartX = null;
                activePointerId = null;
                isDragging = false;
                updateAutoplay();
            });
            carousel.addEventListener('mouseenter', () => {
                isHovered = true;
                updateAutoplay();
            });
            carousel.addEventListener('mouseleave', () => {
                isHovered = false;
                updateAutoplay();
            });
            startAutoplay();
        })();
    </script>
</section>
@if ($flashSaleProducts->isNotEmpty())
    <section data-flash-sale-section class="flash-sale-strip mx-auto my-6 max-w-[1440px] rounded-3xl px-5 py-7 lg:px-10" style="background: linear-gradient(120deg, #7f1d1d 0%, #b91c1c 48%, #ea580c 100%); color: #ffffff;">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div><p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-100">{{ __('shop.home.limited_time') }}</p><h2 class="mt-1 text-2xl font-bold tracking-tight">{{ __('shop.home.flash_sale') }}</h2></div>
            <p class="text-sm font-medium text-white/90">{{ __('shop.home.sale_description') }}</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($flashSaleProducts as $flashSaleProduct)
                @php
                    $flashSaleImage = $flashSaleProduct->image ?: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=85';
                    $remainingSeconds = max(0, $flashSaleProduct->flash_sale_ends_at->timestamp - now()->timestamp);
                @endphp
                <article data-flash-sale-item class="flash-sale-card grid grid-cols-[7rem_1fr] gap-3 p-3 sm:grid-cols-[8rem_1fr]">
                    <a href="{{ route('products.show', $flashSaleProduct) }}" class="relative overflow-hidden rounded-xl bg-slate-100">
                        <img src="{{ str_starts_with($flashSaleImage, 'http') ? $flashSaleImage : asset('storage/'.$flashSaleImage) }}" alt="{{ $flashSaleProduct->name }}" class="flash-sale-image h-full">
                        @php
                            $flashSaleAvailableStock = $flashSaleProduct->availableStock();
                        @endphp
                        @if ($flashSaleAvailableStock === 0)
                            <span class="absolute left-2 top-2 rounded-full bg-slate-950 px-2 py-1 text-[10px] font-bold text-white" style="background-color: #111827; color: #ffffff;">{{ __('shop.stock.out_of_stock') }}</span>
                        @elseif ($flashSaleAvailableStock <= 5)
                            <span class="absolute left-2 top-2 rounded-full bg-amber-100 px-2 py-1 text-[10px] font-bold text-amber-900" style="background-color: #fef3c7; color: #78350f;">{{ __('shop.stock.only_left', ['count' => $flashSaleAvailableStock]) }}</span>
                        @endif
                    </a>
                    <div class="flex min-w-0 flex-col justify-center">
                        <a href="{{ route('products.show', $flashSaleProduct) }}" class="truncate text-sm font-bold text-slate-950">{{ $flashSaleProduct->name }}</a>
                        <div class="mt-1 flex flex-wrap items-baseline gap-2">
                            <span class="text-lg font-bold text-rose-600">{{ \App\Support\CurrencyFormatter::render($flashSaleProduct->effective_price) }}</span>
                            <span class="text-xs font-medium text-slate-400 line-through">{{ \App\Support\CurrencyFormatter::render($flashSaleProduct->price) }}</span>
                        </div>
                        <p class="mt-2 text-xs font-semibold text-slate-500">{{ __('shop.home.ends_in') }} <span class="flash-sale-countdown" data-flash-sale-countdown data-countdown-end="{{ $flashSaleProduct->flash_sale_ends_at->toIso8601String() }}" aria-label="{{ __('shop.home.countdown') }}">{{ sprintf('%02d:%02d:%02d', intdiv($remainingSeconds, 3600), intdiv($remainingSeconds % 3600, 60), $remainingSeconds % 60) }}</span></p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    <script>
        (() => {
            const section = document.querySelector('[data-flash-sale-section]');
            if (!section) {
                return;
            }

            let interval = null;
            const updateCountdowns = () => {
                section.querySelectorAll('[data-flash-sale-countdown]').forEach((countdown) => {
                    const endTime = Date.parse(countdown.dataset.countdownEnd);
                    if (!Number.isFinite(endTime)) {
                        countdown.textContent = '00:00:00';
                        return;
                    }

                    const remaining = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));
                    const hours = String(Math.floor(remaining / 3600)).padStart(2, '0');
                    const minutes = String(Math.floor((remaining % 3600) / 60)).padStart(2, '0');
                    const seconds = String(remaining % 60).padStart(2, '0');
                    countdown.textContent = `${hours}:${minutes}:${seconds}`;

                    if (remaining === 0) {
                        countdown.closest('[data-flash-sale-item]')?.remove();
                    }
                });

                if (!section.querySelector('[data-flash-sale-item]')) {
                    section.hidden = true;
                    if (interval !== null) {
                        window.clearInterval(interval);
                    }
                }
            };

            updateCountdowns();
            interval = window.setInterval(updateCountdowns, 1000);
        })();
    </script>
@endif
<section class="mx-auto max-w-[1440px] px-5 pt-8 lg:px-10">
    <div x-data="{ activeDropdown: null, filterOpen: false, selectedGender: @js(in_array(request('gender'), ['men', 'women'], true) ? request('gender') : null) }" x-init="$watch('filterOpen', value => document.body.classList.toggle('overflow-hidden', value))" @mouseleave="activeDropdown = null" @keydown.window.escape="filterOpen = false" @gender-filter-change.window="selectedGender = $event.detail.gender" class="relative z-40">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
            <nav class="flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" data-ajax-filter-link @click="selectedGender = null" class="border-b-2 pb-2 transition hover:border-orange-500 hover:text-gray-900" :class="selectedGender === null ? 'border-orange-500 text-gray-900' : 'border-transparent text-gray-600'">{{ __('shop.catalog.all_products') }}</a>
                <button type="button" data-ajax-gender="men" @mouseenter="activeDropdown = 'men'" @focus="activeDropdown = 'men'" @click="activeDropdown = null; selectedGender = 'men'" :aria-expanded="activeDropdown === 'men'" :aria-pressed="selectedGender === 'men'" class="border-b-2 pb-2 transition hover:border-orange-500 hover:text-gray-900" :class="selectedGender === 'men' ? 'border-orange-500 text-gray-900' : 'border-transparent text-gray-600'">{{ __('shop.catalog.men') }}</button>
                <button type="button" data-ajax-gender="women" @mouseenter="activeDropdown = 'women'" @focus="activeDropdown = 'women'" @click="activeDropdown = null; selectedGender = 'women'" :aria-expanded="activeDropdown === 'women'" :aria-pressed="selectedGender === 'women'" class="border-b-2 pb-2 transition hover:border-orange-500 hover:text-gray-900" :class="selectedGender === 'women' ? 'border-orange-500 text-gray-900' : 'border-transparent text-gray-600'">{{ __('shop.catalog.women') }}</button>
            </nav>
            <form method="GET" action="{{ route('home') }}" data-ajax-filter-form class="flex min-w-0 flex-1 flex-wrap items-center justify-end gap-2">
                <input type="hidden" name="gender" value="{{ request('gender') }}">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <label class="sr-only" for="home-product-search">{{ __('shop.catalog.search_placeholder') }}</label>
                <div class="relative mx-auto min-w-40 flex-1 md:max-w-md">
                    <img src="{{ asset('img/search.svg') }}" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 object-contain" alt="" aria-hidden="true">
                    <input id="home-product-search" type="search" name="search" value="{{ request('search') }}" maxlength="80" data-live-search data-search-url="{{ url('/api/search-products') }}" aria-controls="home-live-search-results" aria-expanded="false" placeholder="{{ __('shop.catalog.search_placeholder') }}" class="w-full rounded-md border border-gray-200 bg-gray-100 py-2 pl-10 pr-4 text-sm outline-none focus:border-orange-400">
                    <div id="home-live-search-results" data-live-search-results role="listbox" hidden class="live-search-results absolute left-0 right-0 top-full z-50 mt-2"></div>
                </div>
                <label class="sr-only" for="home-product-sort">{{ __('shop.catalog.sort_by') }}</label>
                <select id="home-product-sort" name="sort" class="rounded-md border border-gray-200 bg-white px-4 py-2 text-sm">
                    <option value="" @selected(request('sort') === null)>{{ __('shop.catalog.sort_by') }}</option>
                    <option value="price_low" @selected(request('sort') === 'price_low')>{{ __('shop.catalog.price_low') }}</option>
                    <option value="price_high" @selected(request('sort') === 'price_high')>{{ __('shop.catalog.price_high') }}</option>
                </select>
            </form>
            <button type="button" @click="filterOpen = true" :aria-expanded="filterOpen" aria-haspopup="dialog" aria-controls="home-filter-modal" class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-4 py-2 text-sm font-medium text-gray-800 transition hover:border-gray-900"><img src="{{ asset('img/filter-solid.svg') }}" class="h-4 w-4 object-contain" alt="" aria-hidden="true">{{ __('shop.catalog.filter') }}</button>
        </div>
        <div x-cloak x-show="filterOpen" x-transition.opacity role="dialog" aria-modal="true" aria-labelledby="home-filter-modal-title" id="home-filter-modal" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/50 p-4" @click.self="filterOpen = false">
            <div x-transition:enter="transition ease-out duration-200" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="home-filter-modal-title" class="text-lg font-semibold text-slate-950">{{ __('shop.catalog.filter') }}</h2>
                    <button type="button" @click="filterOpen = false" class="flex h-9 w-9 items-center justify-center rounded-full text-2xl leading-none text-slate-500 transition hover:bg-slate-100 hover:text-slate-950" aria-label="{{ __('app.actions.close') }}">&times;</button>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <button type="button" data-ajax-gender="men" @click="selectedGender = 'men'; filterOpen = false" :class="selectedGender === 'men' ? 'border-orange-500 bg-orange-50 text-orange-700' : 'border-slate-200 bg-white text-slate-800 hover:border-slate-400'" class="rounded-xl border px-4 py-4 text-sm font-semibold">{{ __('shop.catalog.men') }}</button>
                    <button type="button" data-ajax-gender="women" @click="selectedGender = 'women'; filterOpen = false" :class="selectedGender === 'women' ? 'border-orange-500 bg-orange-50 text-orange-700' : 'border-slate-200 bg-white text-slate-800 hover:border-slate-400'" class="rounded-xl border px-4 py-4 text-sm font-semibold">{{ __('shop.catalog.women') }}</button>
                </div>
                <button type="button" data-ajax-gender="" @click="selectedGender = null; filterOpen = false" class="mt-3 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-950">{{ __('shop.catalog.all_products') }}</button>
            </div>
        </div>
        @foreach ([['key' => 'men', 'categories' => $menCategories], ['key' => 'women', 'categories' => $womenCategories]] as $section)
            <div x-cloak x-show="activeDropdown === '{{ $section['key'] }}'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="category-menu-panel absolute left-0 right-0 top-full z-40 border-b border-gray-100 bg-white px-5 py-6 shadow-xl sm:px-8">
                <div class="category-menu-grid">
                    @foreach ($section['categories'] as $category)
                        <a href="{{ route('catalog.index', ['category' => $category->slug, 'gender' => $category->gender]) }}" data-ajax-filter-link class="category-menu-card group">
                            <div class="category-menu-image transition-opacity group-hover:opacity-90">
                                @if ($category->image_url || $category->image)
                                    @php
                                        $categoryImage = $category->image_url ?: $category->image;
                                    @endphp
                                    <img src="{{ str_starts_with($categoryImage, 'http') ? $categoryImage : asset('storage/'.$categoryImage) }}" alt="{{ $category->gender }} {{ $category->name }}" class="transition-transform duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center bg-gradient-to-br from-gray-100 to-gray-300"><svg class="h-14 w-14 text-gray-400" viewBox="0 0 32 32" fill="none" aria-hidden="true"><path d="m10 5 6 3 6-3 7 5-4 6-3-2v13H10V14l-3 2-4-6 7-5Z" fill="currentColor"/><path d="m10 5 6 3 6-3 7 5-4 6-3-2v13H10V14l-3 2-4-6 7-5Z" stroke="white" stroke-linejoin="round" stroke-width="1.4"/></svg></div>
                                @endif
                            </div>
                            <span class="category-menu-name font-medium text-gray-800">{{ $category->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
<section id="collection" class="mx-auto max-w-[1440px] px-5 pb-10 lg:px-10">
    <div class="mb-5 mt-8 flex items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">{{ __('shop.home.new_season') }}</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ __('shop.home.shop_collection_heading') }}</h2>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-slate-700 transition hover:text-orange-600">{{ __('app.actions.view_all') }}</a>
    </div>
    @include('frontend.home._collection-products', ['products' => $products])
</section>
@if ($journalPosts->isNotEmpty())
    <section id="journal" class="mx-auto max-w-[1440px] px-5 pb-12 lg:px-10">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div><p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">{{ __('shop.home.journal_heading') }}</p><h2 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ __('shop.home.stories_heading') }}</h2></div>
            <a href="{{ route('journal.index') }}" class="text-sm font-semibold text-slate-700 transition hover:text-orange-600">{{ __('shop.home.read_stories') }}</a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($journalPosts as $post)
                <a href="{{ route('journal.show', $post) }}" class="group overflow-hidden rounded-2xl border border-slate-100 bg-white">
                    @if ($post->image_url)<img src="{{ str_starts_with($post->image_url, 'http') ? $post->image_url : asset('storage/'.$post->image_url) }}" alt="" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">@endif
                    <div class="p-5"><p class="text-xs text-slate-500">{{ $post->published_at?->format('M d, Y') }}</p><h3 class="mt-2 text-lg font-semibold text-slate-900">{{ $post->title }}</h3><p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">{{ $post->excerpt }}</p></div>
                </a>
            @endforeach
        </div>
    </section>
@endif
@endsection
