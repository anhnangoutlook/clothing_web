@extends('frontend.layouts.master')

@section('title', $journal->title)

@section('content')
<article class="mx-auto max-w-4xl px-5 py-14 lg:px-10">
    <a href="{{ route('journal.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a>
    <p class="mt-8 text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">{{ $journal->published_at?->format('M d, Y') }}</p>
    <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">{{ $journal->title }}</h1>
    @if ($journal->image_url)<img src="{{ str_starts_with($journal->image_url, 'http') ? $journal->image_url : asset('storage/'.$journal->image_url) }}" alt="" class="mt-8 max-h-[560px] w-full rounded-3xl object-cover">@endif
    @if ($journal->excerpt)<p class="mt-8 text-xl leading-8 text-slate-600">{{ $journal->excerpt }}</p>@endif
    <div class="mt-8 whitespace-pre-line text-base leading-8 text-slate-700">{{ $journal->body }}</div>
</article>
@endsection
