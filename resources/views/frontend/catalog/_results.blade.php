<div id="catalog-results" data-ajax-filter-target>
    <p class="mb-5 text-sm text-slate-500">{{ trans_choice('shop.catalog.product_count', $products->total(), ['count' => $products->total()]) }}</p>
    <div class="grid grid-cols-2 gap-x-4 gap-y-9 sm:grid-cols-3 lg:grid-cols-6 lg:gap-x-6">
        @forelse ($products as $product)
            @include('frontend.partials.product-card', ['product' => $product])
        @empty
            <div class="col-span-full rounded-2xl bg-slate-50 p-12 text-center"><p class="font-medium">{{ __('shop.catalog.no_results') }}</p><a href="{{ route('catalog.index') }}" data-ajax-filter-link class="mt-3 inline-block text-sm text-orange-600 underline">{{ __('shop.catalog.clear_filters') }}</a></div>
        @endforelse
    </div>
    <div class="mt-10">{{ $products->links() }}</div>
</div>
