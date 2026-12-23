@extends('frontend.layouts.master')

@section('title', __('shop.history_page.title').' — Fashion')

@section('content')
<section data-history-page class="mx-auto max-w-[1280px] px-5 py-10 lg:px-10">
    <a href="{{ route('profile.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a>
    <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-3xl font-semibold">{{ __('shop.history_page.title') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.history_page.description') }}</p>
        </div>
        @if ($productViews->isNotEmpty())
            <button type="button" data-clear-history data-url="{{ route('profile.history.clear') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-rose-300 hover:text-rose-600">{{ __('shop.history_page.clear') }}</button>
        @endif
    </div>
    <div data-history-list class="mt-8 grid grid-cols-2 gap-x-4 gap-y-9 sm:grid-cols-3 lg:grid-cols-5 lg:gap-x-6">
        @forelse ($productViews as $productView)
            @php($product = $productView->product)
            <div data-history-card data-product-id="{{ $product->getKey() }}" class="relative transition duration-200">
                <p class="mb-2 text-xs text-slate-500">{{ __('shop.history_page.viewed', ['time' => $productView->viewed_at->diffForHumans()]) }}</p>
                @include('frontend.partials.product-card', ['product' => $product])
                <button
                    type="button"
                    data-history-remove
                    data-url="{{ route('profile.history.destroy', $product) }}"
                    aria-label="{{ __('shop.history_page.remove', ['product' => $product->name]) }}"
                    class="absolute right-2 top-9 z-10 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-md transition hover:text-rose-600"
                >{{ __('shop.history_page.remove_button') }}</button>
            </div>
        @empty
            <p data-history-empty class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">{{ __('shop.history_page.empty') }}</p>
        @endforelse
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const historyList = document.querySelector('[data-history-list]');
        const historyPage = document.querySelector('[data-history-page]');
        const emptyState = () => {
            const message = document.createElement('p');
            message.className = 'col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500';
            message.textContent = @js(__('shop.history_page.empty'));
            return message;
        };
        const removeCard = (card) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(8px)';
            window.setTimeout(() => {
                card.remove();
                if (!historyList.querySelector('[data-history-card]')) {
                    historyList.append(emptyState());
                }
            }, 200);
        };

        historyPage.addEventListener('click', async (event) => {
            const removeButton = event.target.closest('[data-history-remove]');
            const clearButton = event.target.closest('[data-clear-history]');
            const button = removeButton ?? clearButton;
            if (!button || button.disabled) {
                return;
            }

            button.disabled = true;
            try {
                const result = await window.AppAjax.request(button.dataset.url, {
                    method: 'DELETE',
                });
                if (removeButton) {
                    removeCard(removeButton.closest('[data-history-card]'));
                } else {
                    historyList.querySelectorAll('[data-history-card]').forEach(removeCard);
                    const clearControl = document.querySelector('[data-clear-history]');
                    clearControl?.remove();
                }
                window.AppAjax.showToast(result.message);
            } catch (error) {
                button.disabled = false;
                window.AppAjax.showToast(error.message, 'error');
            }
        });
    });
</script>
@endsection
