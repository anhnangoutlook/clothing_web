@extends('frontend.layouts.master')

@section('title', __('shop.following_page.title').' — Fashion')

@section('content')
<section class="mx-auto max-w-[1280px] px-5 py-10 lg:px-10">
    <a href="{{ route('profile.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a>
    <h1 class="mt-3 text-3xl font-semibold">{{ __('shop.following_page.title') }}</h1>
    <p class="mt-2 text-sm text-slate-500">{{ __('shop.following_page.description') }}</p>
    <div data-follow-list class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($categories as $category)
            <article data-follow-card data-category-id="{{ $category->getKey() }}" class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition duration-200">
                @php($categoryImage = $category->image_url ?: $category->image)
                @if ($categoryImage)
                    <img src="{{ str_starts_with($categoryImage, 'http') ? $categoryImage : asset('storage/'.$categoryImage) }}" alt="" class="h-20 w-20 rounded-xl bg-slate-100 object-cover">
                @else
                    <div class="grid h-20 w-20 shrink-0 place-items-center rounded-xl bg-slate-100 text-xs font-semibold text-slate-500">{{ $category->name }}</div>
                @endif
                <div class="min-w-0 flex-1">
                    <h2 class="truncate font-semibold text-slate-900">{{ $category->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ trans_choice('shop.following_page.item_count', $category->active_products_count) }}</p>
                    <div class="mt-3 flex flex-wrap gap-3">
                        <a href="{{ route('catalog.index', ['category' => $category->slug, 'gender' => $category->gender]) }}" class="text-sm font-semibold text-orange-600">{{ __('shop.following_page.view_collection') }}</a>
                        <button
                            type="button"
                            data-follow-toggle
                            data-follow-mode="unfollow"
                            data-follow-url="{{ route('profile.following.toggle') }}"
                            data-followable-type="category"
                            data-followable-id="{{ $category->getKey() }}"
                            aria-pressed="true"
                            class="text-sm font-semibold text-slate-600 hover:text-rose-600"
                        >{{ __('shop.following_page.unfollow') }}</button>
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">{{ __('shop.following_page.empty') }}</p>
        @endforelse
    </div>
</section>
@endsection
