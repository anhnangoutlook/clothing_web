<article class="group frontend-product-card">
    @php
    $viewOnlyMode = auth()->check() && auth()->user()->isStorefrontViewOnly();
    $availableStock = $product->availableStock();
    $quickAddVariant = $product->variants->first(fn ($variant) => $variant->availableStock() > 0);
    $availableColors = $product->variants->pluck('color')->filter()->unique();
    $colorSwatches = ['black' => '#000000', 'white' => '#ffffff', 'olive' => '#808000', 'beige' => '#f5f5dc', 'navy' => '#000080', 'light blue' => '#add8e6', 'brown' => '#a52a2a', 'pink' => '#ffc0cb', 'gray' => '#808080', 'khaki' => '#f0e68c', 'blue' => '#0000ff', 'orange' => '#ffa500', 'red' => '#ef4444', 'green' => '#22c55e'];
    if ($availableColors->isEmpty()) {
        $availableColors = collect($product->colors ?? []);
    }
    if ($availableColors->isEmpty()) {
        $availableColors = collect(['#111111', '#dc2626', '#16a34a']);
    }
    $fallbackImage = $product->category?->gender === 'women' ? 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=85' : 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=800&q=85';
    $productImage = $product->image ?: $fallbackImage;
    @endphp
    <div class="frontend-product-card-image relative aspect-square overflow-hidden rounded-md bg-gray-200">
        <a href="{{ route('products.show', $product) }}" class="block h-full w-full">
            <img src="{{ str_starts_with($productImage, 'http') ? $productImage : asset('storage/'.$productImage) }}" alt="{{ $product->name }}" class="h-full w-full object-cover" loading="lazy">
        </a>
        @if ($availableStock === 0)
            <span class="absolute left-3 top-3 rounded-full bg-slate-950 px-3 py-1.5 text-xs font-semibold text-white" style="background-color: #111827; color: #ffffff;">{{ __('shop.stock.out_of_stock') }}</span>
        @elseif ($availableStock <= 5)
            <span class="absolute left-3 top-3 rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-900" style="background-color: #fef3c7; color: #78350f;">{{ __('shop.stock.only_left', ['count' => $availableStock]) }}</span>
        @endif
        @if (! $viewOnlyMode && $availableStock > 0 && (!$product->variants->isNotEmpty() || $quickAddVariant))
            <form method="POST" action="{{ route('cart.add', $product) }}" class="absolute bottom-3 right-3" data-ajax-cart @click.stop>
                @csrf
                @if ($quickAddVariant)
                    <input type="hidden" name="variant_id" value="{{ $quickAddVariant->id }}">
                @endif
                <button type="submit" @click.stop class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-300 bg-white text-black shadow-sm transition-colors hover:border-gray-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black" aria-label="{{ __('shop.product.quick_add', ['product' => $product->name]) }}">
                    <img src="{{ asset('img/plus.svg') }}" class="h-4 w-4 object-contain" alt="" aria-hidden="true">
                </button>
            </form>
        @elseif (! $viewOnlyMode && $availableStock === 0)
            <span class="absolute bottom-3 right-3 rounded-full bg-white/90 px-3 py-2 text-xs text-gray-500">{{ __('shop.stock.out_of_stock') }}</span>
        @endif
    </div>
    <div class="pt-3">
        <a href="{{ route('products.show', $product) }}" class="text-sm font-bold">{{ $product->name }}</a>
        <p class="mt-1 text-lg font-bold">
            @if ($product->isFlashSaleActive())
                <span class="text-rose-600">{{ \App\Support\CurrencyFormatter::render($product->effective_price) }}</span><span class="ml-2 text-xs font-medium text-slate-400 line-through">{{ \App\Support\CurrencyFormatter::render($product->price) }}</span>
            @elseif ($product->hasActiveDiscount())
                <span class="text-rose-600">{{ \App\Support\CurrencyFormatter::render($product->effective_price) }}</span><span class="ml-2 text-xs font-medium text-slate-400 line-through">{{ \App\Support\CurrencyFormatter::render($product->price) }}</span>
            @else
                {{ \App\Support\CurrencyFormatter::render($product->effective_price) }}
            @endif
        </p>
        <div class="mt-2 flex gap-1.5" role="list" aria-label="{{ __('shop.product.available_colors') }}">
            @foreach ($availableColors as $color)
                @php
                $swatchColor = preg_match('/^#[0-9a-f]{6}$/i', $color) ? $color : ($colorSwatches[strtolower($color)] ?? '#94a3b8');
                @endphp
                <span title="{{ $color }}" role="listitem" aria-label="{{ $color }}" class="h-3 w-3 rounded-full border border-black/10" style="background-color: {{ $swatchColor }}"></span>
            @endforeach
        </div>
    </div>
</article>
