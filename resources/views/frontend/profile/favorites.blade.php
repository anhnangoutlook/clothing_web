@extends('frontend.layouts.master')

@section('title', __('shop.favorites.title').' — Fashion')

@section('content')
<section class="mx-auto max-w-[1280px] px-5 py-10 lg:px-10">
    <a href="{{ route('profile.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a>
    <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-3xl font-semibold">{{ __('shop.favorites.title') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.favorites.description') }}</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-orange-600">{{ __('shop.favorites.continue_shopping') }}</a>
    </div>
    <div data-favorites-list class="mt-8 grid grid-cols-2 gap-x-4 gap-y-9 sm:grid-cols-3 lg:grid-cols-5 lg:gap-x-6">
        @forelse ($products as $product)
            <div data-favorite-card class="relative transition duration-200">
                @include('frontend.partials.product-card', ['product' => $product])
                @if (! (auth()->check() && auth()->user()->isStorefrontViewOnly()))
                <button
                    type="button"
                    data-favorite-remove
                    data-url="{{ route('wishlist.toggle', $product) }}"
                    aria-label="{{ __('shop.favorites.remove', ['product' => $product->name]) }}"
                    class="absolute right-2 top-2 z-10 grid h-9 w-9 place-items-center rounded-full bg-white shadow-md transition hover:bg-rose-50"
                ><img src="{{ asset('img/fav.svg') }}" class="h-5 w-5 object-contain" alt="" aria-hidden="true"></button>
                @endif
            </div>
        @empty
            <p data-favorites-empty class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">{{ __('shop.favorites.empty') }}</p>
        @endforelse
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const favoritesList = document.querySelector('[data-favorites-list]');
        favoritesList.addEventListener('click', async (event) => {
            const button = event.target.closest('[data-favorite-remove]');
            if (!button || button.disabled) {
                return;
            }

            button.disabled = true;
            try {
                const result = await window.AppAjax.request(button.dataset.url, { method: 'POST' });
                const card = button.closest('[data-favorite-card]');
                card.style.opacity = '0';
                card.style.transform = 'translateY(8px)';
                window.setTimeout(() => {
                    card.remove();
                    if (!favoritesList.querySelector('[data-favorite-card]')) {
                        const emptyState = document.createElement('p');
                        emptyState.className = 'col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500';
                        emptyState.textContent = @js(__('shop.favorites.empty'));
                        favoritesList.append(emptyState);
                    }
                }, 200);
                window.AppAjax.showToast(result.message);
            } catch (error) {
                button.disabled = false;
                window.AppAjax.showToast(error.message, 'error');
            }
        });
    });
</script>
@endsection
