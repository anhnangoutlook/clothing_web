@extends('frontend.layouts.master')

@section('title', $product->name.' — Fashion')

@section('content')
<style>
    .product-detail-section {
        box-sizing: border-box;
        width: 100%;
        padding: 0 16px 16px;
    }

    .product-detail-breadcrumb {
        display: flex;
        align-items: center;
        gap: 12px;
        max-width: 1100px;
        margin: 6px auto 12px;
    }

    .product-detail-card,
    .product-detail-card * {
        box-sizing: border-box;
    }

    .product-detail-card {
        display: grid;
        grid-template-columns: 540px minmax(0, 1fr);
        align-items: start;
        gap: 32px;
        width: 100%;
        max-width: 1100px;
        margin: 12px auto;
        padding: 20px 24px;
        border-radius: 16px;
        background: #f3f4f6;
    }

    .product-gallery {
        width: 540px;
        max-width: 100%;
        min-width: 0;
    }

    .product-gallery-main-image {
        display: block;
        position: relative;
        overflow: hidden;
        width: 100%;
        aspect-ratio: 1;
        padding: 0;
        border: 0;
        border-radius: 8px;
        background: #fff;
    }

    .product-gallery-main-image::after {
        position: absolute;
        inset: 0;
        border-radius: 8px;
        background: var(--product-recolor, transparent);
        content: "";
        opacity: 0.12;
        pointer-events: none;
        mix-blend-mode: multiply;
    }

    .product-gallery img {
        display: block;
        width: 100%;
        height: 100%;
        border-radius: 8px;
        object-fit: contain;
        transition: opacity 240ms ease;
    }

    .product-image-crossfade {
        animation: product-image-fade 240ms ease;
    }

    @keyframes product-image-fade {
        from {
            opacity: 0.35;
        }
        to {
            opacity: 1;
        }
    }

    .product-detail-info {
        display: flex;
        min-width: 0;
        flex-direction: column;
        justify-content: flex-start;
        padding: 0;
    }

    .product-detail-category {
        margin: 0 0 8px;
        font-size: 11px;
    }

    .product-detail-title {
        margin: 0;
        font-size: clamp(24px, 2.5vw, 32px);
        line-height: 1.15;
    }

    .product-detail-price {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 8px;
        margin-top: 12px;
    }

    .product-detail-price-current {
        font-size: 23px;
        line-height: 1.2;
    }

    .product-detail-price-original {
        font-size: 16px;
    }

    .product-detail-sku {
        font-size: 11px;
    }

    .product-detail-description {
        display: -webkit-box;
        overflow: hidden;
        margin: 12px 0 0;
        line-height: 1.5;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
    }

    .product-detail-form {
        margin-top: 16px;
    }

    .product-detail-variants {
        display: grid;
        gap: 14px;
    }

    .product-detail-variants legend {
        margin-bottom: 7px;
    }

    .product-detail-colors {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .product-detail-color {
        width: 32px;
        height: 32px;
    }

    .product-detail-sizes {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .product-detail-size {
        min-width: 42px;
        height: 36px;
        padding: 0 12px;
    }

    .product-detail-actions {
        display: grid;
        grid-template-columns: 88px minmax(0, 1fr) 44px;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
    }

    .product-detail-quantity,
    .product-detail-action-button {
        height: 44px;
    }

    .product-detail-cart-button {
        background-color: #6b7280;
    }

    .product-detail-cart-button:hover:not(:disabled) {
        background-color: #4b5563;
    }

    .product-detail-quantity {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-radius: 9999px;
    }

    .product-detail-quantity button {
        display: grid;
        place-items: center;
        width: 30px;
        height: 44px;
    }

    .product-detail-wishlist {
        display: grid;
        place-items: center;
        width: 44px;
    }

    .product-detail-stock {
        margin-top: 8px;
        font-size: 11px;
    }

    @media (max-width: 1000px) {
        .product-detail-card {
            grid-template-columns: minmax(0, 1fr);
            gap: 24px;
        }

        .product-gallery,
        .product-detail-info {
            width: 540px;
            max-width: 100%;
            margin: 0 auto;
        }
    }

    @media (max-width: 620px) {
        .product-detail-section {
            padding-right: 12px;
            padding-left: 12px;
        }

        .product-detail-card {
            gap: 20px;
            padding: 16px 12px;
        }

        .product-gallery-main-image {
            width: 100%;
            height: auto;
            aspect-ratio: 1;
        }

        .product-detail-actions {
            grid-template-columns: 78px minmax(0, 1fr) 42px;
            gap: 8px;
        }

        .product-detail-wishlist {
            width: 42px;
        }
    }
</style>

<section class="product-detail-section" x-data="{
    variants: @js($variants),
    productStock: @js($product->availableStock()),
    selectedColor: @js($initialColor),
    selectedSize: @js($initialSize),
    mainImage: @js($productImages[0]),
    defaultMainImage: @js($productImages[0]),
    quantity: 1,
    get selectedVariant() {
        return this.variants.find((variant) => variant.color === this.selectedColor && variant.size === this.selectedSize) ?? null;
    },
    get availableStock() {
        return this.selectedVariant ? Math.min(this.productStock, this.selectedVariant.stock) : (this.variants.length ? 0 : this.productStock);
    },
    get stockForBadge() {
        return this.selectedVariant ? this.availableStock : this.productStock;
    },
    get canAdd() {
        return this.availableStock > 0;
    },
    get recolor() {
        const colors = {
            black: '#111111', brown: '#8b5e3c', white: '#ffffff', navy: '#172554',
            olive: '#808000', beige: '#f5f5dc', gray: '#808080', grey: '#808080',
            pink: '#ffc0cb', red: '#dc2626', green: '#16a34a', blue: '#2563eb',
            'light blue': '#add8e6', orange: '#f97316'
        };
        const value = this.selectedColor ? String(this.selectedColor).toLowerCase() : '';
        return /^#[0-9a-f]{6}$/i.test(value) ? value : (colors[value] || '#94a3b8');
    },
    isColorAvailable(color) {
        return this.productStock > 0 && this.variants.some((variant) => variant.color === color && variant.stock > 0);
    },
    isSizeAvailable(size) {
        return this.productStock > 0 && this.variants.some((variant) => variant.color === this.selectedColor && variant.size === size && variant.stock > 0);
    },
    selectColor(color) {
        this.selectedColor = color;
        if (!this.isSizeAvailable(this.selectedSize)) {
            const availableVariant = this.variants.find((variant) => variant.color === color && variant.stock > 0);
            this.selectedSize = availableVariant ? availableVariant.size : null;
        }
        this.mainImage = this.defaultMainImage;
        this.quantity = 1;
    },
    selectSize(size) {
        this.selectedSize = size;
        this.quantity = 1;
    }
}">
    <a href="{{ route('home') }}" class="product-detail-breadcrumb text-slate-600 transition hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
    </a>

    @php
    $colorSwatches = ['black' => '#111111', 'brown' => '#8b5e3c', 'white' => '#ffffff', 'navy' => '#172554', 'olive' => '#808000', 'beige' => '#f5f5dc', 'gray' => '#808080', 'grey' => '#808080', 'pink' => '#ffc0cb', 'red' => '#dc2626', 'green' => '#16a34a', 'blue' => '#2563eb', 'light blue' => '#add8e6', 'orange' => '#f97316'];
    @endphp
    <div class="product-detail-card">
        <div class="product-gallery">
            <div class="product-gallery-main-image" :style="{ '--product-recolor': recolor }" role="img" aria-label="{{ __('shop.product.main_image') }}">
                <img x-ref="mainProductImage" :src="mainImage" src="{{ $productImages[0] }}" alt="{{ $product->name }}">
            </div>
        </div>

        <div class="product-detail-info">
            <p class="product-detail-category font-bold uppercase tracking-[.25em] text-orange-600">{{ $product->category?->name ?? __('shop.product.collection') }}</p>
            <h1 class="product-detail-title font-bold tracking-tight text-slate-950">{{ $product->name }}</h1>
            <div class="mt-3 flex flex-wrap gap-2">
                <span x-cloak x-show="stockForBadge === 0" class="rounded-full bg-slate-950 px-3 py-1.5 text-xs font-semibold text-white" style="background-color: #111827; color: #ffffff;">{{ __('shop.stock.out_of_stock') }}</span>
                <span x-cloak x-show="stockForBadge > 0 && stockForBadge <= 5" class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-900" style="background-color: #fef3c7; color: #78350f;" x-text="@js(__('shop.stock.only_left', ['count' => '__COUNT__'])).replace('__COUNT__', stockForBadge)"></span>
                @if ($product->isFlashSaleActive())
                    <span class="rounded-full bg-rose-100 px-3 py-1.5 text-xs font-semibold text-rose-700">{{ __('shop.product.flash_sale_badge') }}</span>
                @endif
            </div>
            <div class="product-detail-price">
                @if ($product->isFlashSaleActive())
                    <span class="product-detail-price-current font-bold text-rose-600">{{ \App\Support\CurrencyFormatter::render($product->effective_price) }}</span>
                    <span class="product-detail-price-original text-slate-400 line-through">{{ \App\Support\CurrencyFormatter::render($product->price) }}</span>
                @elseif ($product->hasActiveDiscount())
                    <span class="product-detail-price-current font-bold text-rose-600">{{ \App\Support\CurrencyFormatter::render($product->effective_price) }}</span>
                    <span class="product-detail-price-original text-slate-400 line-through">{{ \App\Support\CurrencyFormatter::render($product->price) }}</span>
                @else
                    <span class="product-detail-price-current font-bold text-slate-950">{{ \App\Support\CurrencyFormatter::render($product->effective_price) }}</span>
                @endif
                @if ($product->sku)
                    <span class="product-detail-sku font-medium text-slate-400">SKU {{ $product->sku }}</span>
                @endif
            </div>
            <p class="product-detail-description text-slate-600">{{ $product->description ?: __('shop.product.description_fallback') }}</p>

            @php
                $viewOnlyMode = auth()->check() && auth()->user()->isStorefrontViewOnly();
            @endphp
            <form method="POST" action="{{ route('cart.add', $product) }}" class="product-detail-form" data-ajax-cart>
                @csrf
                <input type="hidden" name="quantity" :value="quantity">
                @if ($variants !== [])
                    <input type="hidden" name="variant_id" :value="selectedVariant?.id ?? ''">
                    <input type="hidden" name="color" :value="selectedColor ?? ''">
                    <input type="hidden" name="size" :value="selectedSize ?? ''">
                    <div class="product-detail-variants">
                        <fieldset>
                            <legend class="text-sm font-semibold text-slate-900">{{ __('shop.product.color') }} <span class="font-normal text-slate-500" x-text="selectedColor"></span></legend>
                            <div class="product-detail-colors">
                                @foreach ($colors as $color)
                                    @php
                                    $swatchColor = preg_match('/^#[0-9a-f]{6}$/i', $color) ? $color : ($colorSwatches[strtolower($color)] ?? '#94a3b8');
                                    @endphp
                                    <button type="button" @click="selectColor(@js($color))" :disabled="!isColorAvailable(@js($color))" :aria-pressed="selectedColor === @js($color)" :class="selectedColor === @js($color) ? 'ring-2 ring-orange-500 ring-offset-2' : 'ring-1 ring-slate-300'" class="product-detail-color rounded-full transition disabled:cursor-not-allowed disabled:opacity-35" style="background-color: {{ $swatchColor }}" aria-label="{{ __('shop.product.select_color', ['color' => $color]) }}" title="{{ $color }}"></button>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="text-sm font-semibold text-slate-900">{{ __('shop.product.size') }} <span class="font-normal text-slate-500" x-text="selectedSize"></span></legend>
                            <div class="product-detail-sizes">
                                @foreach ($sizes as $size)
                                    <button type="button" @click="selectSize(@js($size))" :disabled="!isSizeAvailable(@js($size))" :aria-pressed="selectedSize === @js($size)" :class="selectedSize === @js($size) ? 'border-slate-950 bg-slate-950 text-white' : 'border-slate-300 bg-white text-slate-700'" class="product-detail-size rounded-lg border text-sm font-semibold transition hover:border-slate-950 disabled:cursor-not-allowed disabled:opacity-35">{{ $size }}</button>
                                @endforeach
                                <button type="button" data-size-guide-open class="px-2 text-xs font-semibold text-slate-600 underline underline-offset-4 hover:text-orange-600">{{ __('shop.product.size_guide') }}</button>
                            </div>
                        </fieldset>
                    </div>
                @else
                    <p class="text-sm text-slate-600">{{ __('shop.product.one_size_standard_color') }}</p>
                @endif

                @if (! $viewOnlyMode)
                <div class="product-detail-actions">
                    <div class="product-detail-quantity border border-slate-300 bg-white">
                        <button type="button" class="text-lg" @click="quantity = Math.max(1, quantity - 1)" aria-label="{{ __('shop.cart.decrease_quantity') }}">−</button>
                        <span class="text-center text-sm font-semibold" x-text="quantity"></span>
                        <button type="button" class="text-lg" @click="quantity = Math.min(20, availableStock || 20, quantity + 1)" aria-label="{{ __('shop.cart.increase_quantity') }}">+</button>
                    </div>
                    <button type="submit" :disabled="!canAdd" class="product-detail-action-button product-detail-cart-button rounded-full bg-gray-500 px-4 text-sm font-bold text-white transition hover:bg-gray-600 disabled:cursor-not-allowed disabled:bg-slate-400">
                        {{ __('shop.product.add_to_cart') }}
                    </button>
                    <button type="button" data-wishlist-url="{{ route('wishlist.toggle', $product) }}" data-login-url="{{ route('login') }}" aria-pressed="{{ $isWishlisted ? 'true' : 'false' }}" class="product-detail-action-button product-detail-wishlist rounded-full border border-slate-300 bg-white transition hover:border-slate-950 {{ $isWishlisted ? 'border-rose-500 bg-rose-50 text-amber-500' : 'text-slate-500' }}" aria-label="{{ $isWishlisted ? __('shop.product.remove_wishlist') : __('shop.product.add_wishlist') }}">
                        <svg data-wishlist-icon viewBox="0 0 24 24" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6" aria-hidden="true">
                            <path d="m12 2.75 2.78 5.63 6.22.9-4.5 4.39 1.06 6.19L12 17.02l-5.56 2.84 1.06-6.19-4.5-4.39 6.22-.9L12 2.75Z"/>
                        </svg>
                    </button>
                </div>
                <p class="product-detail-stock text-slate-500" x-show="canAdd"><span x-text="availableStock"></span> {{ __('shop.product.available') }}</p>
                <p class="product-detail-stock text-sm font-medium text-slate-500" x-show="!canAdd && stockForBadge === 0">{{ __('shop.stock.out_of_stock') }}</p>
                <p class="product-detail-stock text-sm font-medium text-slate-500" x-show="variants.length > 0 && !selectedVariant && productStock > 0">{{ __('shop.product.choose_variant') }}</p>
                @endif
            </form>
        </div>
    </div>
</section>
<div data-size-guide-modal class="size-guide-modal" hidden>
    <div data-size-guide-overlay class="absolute inset-0" aria-hidden="true"></div>
    <section role="dialog" aria-modal="true" aria-labelledby="size-guide-title" class="size-guide-dialog relative z-10">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.2em] text-orange-600">{{ __('shop.product.find_your_fit') }}</p>
                <h2 id="size-guide-title" class="mt-1 text-xl font-semibold">{{ __('shop.product.size_guide') }}</h2>
            </div>
            <button type="button" data-size-guide-close class="rounded-full px-3 py-1 text-xl text-slate-500 hover:bg-slate-100" aria-label="{{ __('app.actions.close') }}">&times;</button>
        </div>
        <div class="mt-5 flex items-center justify-between gap-3">
            <p class="text-sm text-slate-600">{{ __('shop.product.measurements_approximate') }}</p>
            <div class="inline-flex rounded-full border border-slate-200 p-1" role="group" aria-label="{{ __('shop.product.measurement_unit') }}">
                <button type="button" data-size-unit="cm" aria-pressed="true" class="rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">CM</button>
                <button type="button" data-size-unit="in" aria-pressed="false" class="rounded-full px-3 py-1.5 text-xs font-semibold text-slate-600">{{ __('shop.product.inches') }}</button>
            </div>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-xs sm:text-sm">
                <thead class="bg-slate-50 text-slate-500"><tr><th class="p-3">{{ __('shop.product.size') }}</th><th class="p-3">{{ __('shop.product.chest') }}</th><th class="p-3">{{ __('shop.product.waist') }}</th><th class="p-3">{{ __('shop.product.length') }}</th><th class="p-3">{{ __('shop.product.recommended_height_weight') }}</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <tr data-size-row data-chest="92" data-waist="76" data-length="68" data-height-min="160" data-height-max="170" data-weight-min="50" data-weight-max="60"><td class="p-3 font-semibold">S</td><td data-measure="chest" class="p-3"></td><td data-measure="waist" class="p-3"></td><td data-measure="length" class="p-3"></td><td data-measure="recommendation" class="p-3"></td></tr>
                    <tr data-size-row data-chest="98" data-waist="82" data-length="70" data-height-min="165" data-height-max="175" data-weight-min="60" data-weight-max="70"><td class="p-3 font-semibold">M</td><td data-measure="chest" class="p-3"></td><td data-measure="waist" class="p-3"></td><td data-measure="length" class="p-3"></td><td data-measure="recommendation" class="p-3"></td></tr>
                    <tr data-size-row data-chest="104" data-waist="88" data-length="72" data-height-min="170" data-height-max="180" data-weight-min="70" data-weight-max="80"><td class="p-3 font-semibold">L</td><td data-measure="chest" class="p-3"></td><td data-measure="waist" class="p-3"></td><td data-measure="length" class="p-3"></td><td data-measure="recommendation" class="p-3"></td></tr>
                    <tr data-size-row data-chest="110" data-waist="94" data-length="74" data-height-min="175" data-height-max="185" data-weight-min="80" data-weight-max="90"><td class="p-3 font-semibold">XL</td><td data-measure="chest" class="p-3"></td><td data-measure="waist" class="p-3"></td><td data-measure="length" class="p-3"></td><td data-measure="recommendation" class="p-3"></td></tr>
                    <tr data-size-row data-chest="116" data-waist="100" data-length="76" data-height-min="180" data-height-max="190" data-weight-min="90" data-weight-max="100"><td class="p-3 font-semibold">XXL</td><td data-measure="chest" class="p-3"></td><td data-measure="waist" class="p-3"></td><td data-measure="length" class="p-3"></td><td data-measure="recommendation" class="p-3"></td></tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
<section class="mx-auto mt-8 max-w-[1100px] px-4 sm:px-6">
    <div class="rounded-2xl border border-slate-200 p-5 sm:p-7">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.2em] text-orange-600">{{ __('shop.product.customer_feedback') }}</p>
                <h2 class="mt-1 text-xl font-semibold text-slate-950">{{ __('shop.product.reviews') }}</h2>
            </div>
            <p class="text-sm text-slate-600"><span data-review-average class="font-semibold text-slate-900">{{ number_format($averageRating, 1) }} / 5</span> · <span data-review-count>{{ $reviewCount }}</span> {{ trans_choice('shop.product.review_count', $reviewCount, ['count' => $reviewCount]) }}</p>
        </div>
        <div class="mt-5 grid gap-6 lg:grid-cols-[1.2fr_.8fr]">
            <div class="space-y-4" data-review-list>
                @forelse ($reviews as $review)
                    <article class="border-t border-slate-100 pt-4 first:border-0 first:pt-0">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-sm font-semibold">{{ $review->user?->name ?? __('shop.product.customer') }}</p>
                            <span class="text-sm text-amber-500" aria-label="{{ __('shop.product.reviews_out_of', ['rating' => $review->rating]) }}">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                        </div>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $review->comment }}</p>
                        <time class="mt-2 block text-xs text-slate-400" datetime="{{ $review->created_at->toIso8601String() }}">{{ $review->created_at->format('M d, Y') }}</time>
                    </article>
                @empty
                    <p data-empty-reviews class="border-t border-slate-100 pt-4 text-sm text-slate-500">{{ __('shop.product.no_reviews') }}</p>
                @endforelse
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                @auth
                    <h3 class="font-semibold">{{ __('shop.product.write_review') }}</h3>
                    <form method="POST" action="{{ route('reviews.store', $product) }}" class="mt-4 grid gap-3" data-ajax-review>
                        @csrf
                        <label class="text-sm font-medium text-slate-700">{{ __('shop.product.rating') }}
                            <select name="rating" required class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2">
                                @foreach (range(5, 1) as $rating)
                                    <option value="{{ $rating }}" @selected(old('rating') == $rating)>{{ $rating }} {{ trans_choice('shop.product.star', $rating, ['count' => $rating]) }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-sm font-medium text-slate-700">{{ __('shop.product.your_review') }}
                            <textarea name="comment" rows="3" maxlength="2000" required class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2">{{ old('comment') }}</textarea>
                        </label>
                        <button class="rounded-full bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">{{ __('shop.product.submit_review') }}</button>
                    </form>
                @else
                    <p class="text-sm text-slate-600">{{ __('shop.product.sign_in_prompt') }}</p>
                    <a href="{{ route('login') }}" class="mt-3 inline-flex rounded-full bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">{{ __('shop.product.sign_in') }}</a>
                @endauth
            </div>
        </div>
    </div>
</section>
@if ($relatedProducts->isNotEmpty())
    <section class="mx-auto mt-10 max-w-[1100px] px-4 sm:px-6">
        <div class="mb-4 flex items-end justify-between">
            <div><p class="text-xs font-bold uppercase tracking-[.2em] text-orange-600">{{ __('shop.product.curated') }}</p><h2 class="mt-1 text-xl font-semibold">{{ __('shop.product.related_products') }}</h2></div>
            <a href="{{ route('catalog.index', ['gender' => $product->gender, 'category' => $product->category?->slug]) }}" class="text-sm font-semibold text-slate-600 hover:text-orange-600">{{ __('shop.home.view_collection') }}</a>
        </div>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($relatedProducts as $relatedProduct)
                @php
                $relatedImage = $relatedProduct->image ?: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=85';
                @endphp
                <article class="min-w-0">
                    <a href="{{ route('products.show', $relatedProduct) }}" class="relative block aspect-[3/4] overflow-hidden rounded-xl bg-slate-100">
                        <img src="{{ str_starts_with($relatedImage, 'http') ? $relatedImage : asset('storage/'.$relatedImage) }}" alt="{{ $relatedProduct->name }}" class="h-full w-full object-cover" loading="lazy">
                        @php
                            $relatedAvailableStock = $relatedProduct->availableStock();
                        @endphp
                        @if ($relatedAvailableStock === 0)
                            <span class="absolute left-2 top-2 rounded-full bg-slate-950 px-2 py-1.5 text-[10px] font-semibold text-white" style="background-color: #111827; color: #ffffff;">{{ __('shop.stock.out_of_stock') }}</span>
                        @elseif ($relatedAvailableStock <= 5)
                            <span class="absolute left-2 top-2 rounded-full bg-amber-100 px-2 py-1.5 text-[10px] font-semibold text-amber-900" style="background-color: #fef3c7; color: #78350f;">{{ __('shop.stock.only_left', ['count' => $relatedAvailableStock]) }}</span>
                        @endif
                    </a>
                    <a href="{{ route('products.show', $relatedProduct) }}" class="mt-2 block truncate text-sm font-semibold">{{ $relatedProduct->name }}</a>
                    <p class="mt-1 text-sm font-bold">
                        @if ($relatedProduct->isFlashSaleActive())
                            <span class="text-rose-600">{{ \App\Support\CurrencyFormatter::render($relatedProduct->effective_price) }}</span><span class="ml-1 text-xs text-slate-400 line-through">{{ \App\Support\CurrencyFormatter::render($relatedProduct->price) }}</span>
                        @else
                            {{ \App\Support\CurrencyFormatter::render($relatedProduct->effective_price) }}
                        @endif
                    </p>
                </article>
            @endforeach
        </div>
    </section>
@endif
@endsection
