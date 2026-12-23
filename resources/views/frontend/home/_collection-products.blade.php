<div id="home-products-grid" data-ajax-filter-target class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6">
    @forelse ($products as $product)
        <article class="group frontend-product-card">
            @php
                $productGender = strtolower($product->category?->gender ?? '');
                $fallbackImage = $productGender === 'men'
                    ? 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=85'
                    : 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=85';
                $productImage = $product->image ?? $fallbackImage;
                $availableStock = $product->availableStock();
                $quickAddVariant = $product->variants->first(fn ($variant) => $variant->availableStock() > 0);
                $availableColors = $product->variants->pluck('color')->filter()->unique()->values();
                if ($availableColors->isEmpty()) {
                    $availableColors = collect($product->colors ?? [])->filter()->unique()->values();
                }
                $colorSwatches = [
                    'black' => '#000000',
                    'white' => '#ffffff',
                    'olive' => '#808000',
                    'beige' => '#f5f5dc',
                    'navy' => '#000080',
                    'light blue' => '#add8e6',
                    'brown' => '#a52a2a',
                    'pink' => '#ffc0cb',
                    'gray' => '#808080',
                    'khaki' => '#f0e68c',
                    'blue' => '#0000ff',
                    'orange' => '#ffa500',
                    'red' => '#dc2626',
                    'green' => '#16a34a',
                ];
                if ($availableColors->isEmpty()) {
                    $availableColors = collect(['#111111', '#dc2626', '#16a34a']);
                }
            @endphp
            <div class="frontend-product-card-image relative aspect-[3/4] overflow-hidden rounded-md bg-slate-100">
                <a href="{{ route('products.show', $product) }}" class="block h-full w-full">
                    <img src="{{ str_starts_with($productImage, 'http') ? $productImage : asset('storage/'.$productImage) }}" alt="{{ $product->product_name }}" class="h-full w-full object-cover">
                </a>
                @if ($availableStock === 0)
                    <span class="absolute left-2 top-2 rounded-full bg-slate-950 px-3 py-1.5 text-xs font-semibold text-white" style="background-color: #111827; color: #ffffff;">{{ __('shop.stock.out_of_stock') }}</span>
                @elseif ($availableStock <= 5)
                    <span class="absolute left-2 top-2 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-900" style="background-color: #fef3c7; color: #78350f;">{{ __('shop.stock.only_left', ['count' => $availableStock]) }}</span>
                @endif
                @if (! (auth()->check() && auth()->user()->isStorefrontViewOnly()) && $availableStock > 0 && (!$product->variants->isNotEmpty() || $quickAddVariant))
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="absolute bottom-3 right-3" data-ajax-cart @click.stop>
                        @csrf
                        @if ($quickAddVariant)<input type="hidden" name="variant_id" value="{{ $quickAddVariant->id }}">@endif
                        <button type="submit" @click.stop class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-300 bg-white text-black shadow-sm transition-colors hover:border-gray-500" aria-label="{{ __('shop.product.quick_add', ['product' => $product->product_name]) }}">
                            <img src="{{ asset('img/plus.svg') }}" class="h-4 w-4 object-contain" alt="" aria-hidden="true">
                        </button>
                    </form>
                @elseif (! (auth()->check() && auth()->user()->isStorefrontViewOnly()) && $availableStock === 0)
                    <span class="absolute bottom-2 right-2 rounded-full bg-white/90 px-3 py-2 text-xs text-gray-500" style="position: absolute; right: 0.5rem; bottom: 0.5rem;">{{ __('shop.stock.out_of_stock') }}</span>
                @endif
            </div>
            <a href="{{ route('products.show', $product) }}" class="mt-3 block truncate text-sm font-semibold text-slate-900">{{ $product->product_name }}</a>
            <p class="mt-1 text-base font-semibold text-slate-900">
                @if ($product->isFlashSaleActive())
                    <span class="text-rose-600">{{ \App\Support\CurrencyFormatter::render($product->effective_price) }}</span><span class="ml-2 text-xs text-slate-400 line-through">{{ \App\Support\CurrencyFormatter::render($product->price) }}</span>
                @elseif ($product->hasActiveDiscount())
                    {{ \App\Support\CurrencyFormatter::render($product->effective_price) }}<span class="ml-2 text-xs text-slate-400 line-through">{{ \App\Support\CurrencyFormatter::render($product->price) }}</span>
                @else
                    {{ \App\Support\CurrencyFormatter::render($product->effective_price) }}
                @endif
            </p>
            <div class="mt-2 flex gap-1.5" role="list" aria-label="{{ __('shop.product.available_colors') }}">
                @foreach ($availableColors as $color)
                    @php
                        $swatchColor = $colorSwatches[strtolower($color)] ?? '#94a3b8';
                        if (preg_match('/^#[0-9a-f]{6}$/i', $color)) {
                            $swatchColor = $color;
                        }
                    @endphp
                    <span title="{{ $color }}" role="listitem" aria-label="{{ $color }}" class="h-3 w-3 rounded-full border border-black/10" style="background-color: {{ $swatchColor }}"></span>
                @endforeach
            </div>
            <p class="mt-1 text-xs font-medium text-slate-500">{{ $product->category?->gender === 'men' ? __('shop.catalog.men') : ($product->category?->gender === 'women' ? __('shop.catalog.women') : __('shop.catalog.unisex')) }}</p>
        </article>
    @empty
        <div class="col-span-full rounded-2xl bg-slate-50 p-10 text-center">
            <p class="font-medium text-slate-700">{{ __('shop.catalog.no_products') }}</p>
            <a href="{{ route('catalog.index') }}" class="mt-3 inline-block text-sm font-semibold text-orange-600 underline">{{ __('shop.catalog.browse_shop') }}</a>
        </div>
    @endforelse
</div>
