@extends('frontend.layouts.master')

@section('title', __('shop.content.journal'))

@section('content')
<section class="mx-auto max-w-[1440px] px-5 py-14 lg:px-10">
    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">{{ __('shop.content.journal_eyebrow') }}</p>
    <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900">{{ __('shop.content.journal_title') }}</h1>
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $post)
            <a href="{{ route('journal.show', $post) }}" class="group overflow-hidden rounded-2xl border border-slate-100 bg-white">
                @if ($post->image_url)<img src="{{ str_starts_with($post->image_url, 'http') ? $post->image_url : asset('storage/'.$post->image_url) }}" alt="" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">@endif
                <div class="p-5"><p class="text-xs text-slate-500">{{ $post->published_at?->format('M d, Y') }}</p><h2 class="mt-2 text-xl font-semibold text-slate-900">{{ $post->title }}</h2><p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">{{ $post->excerpt }}</p><span class="mt-4 inline-block text-sm font-semibold text-orange-700">{{ __('shop.content.read_story') }}</span></div>
            </a>
        @empty
            <div class="rounded-2xl bg-slate-50 p-8 text-slate-600 sm:col-span-2 lg:col-span-3">{{ __('shop.content.coming_soon') }}</div>
        @endforelse
    </div>
    <div class="mt-8">{{ $posts->links() }}</div>
</section>
@endsection
