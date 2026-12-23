@extends('frontend.layouts.master')

@section('title', 'Creators')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-700">Creator community</p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900">Meet our creators</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Approved partners share clearly disclosed campaigns and product stories.</p>
            </div>
            @auth
                @if (auth()->user()->role === 'customer')
                    <a href="{{ route('creator.application') }}" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white">Apply as a creator</a>
                @endif
            @endauth
        </div>

        <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($creators as $creator)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">{{ $creator->public_name }}</h2>
                    @if ($creator->social_handle)
                        <p class="mt-1 text-sm text-orange-700">{{ $creator->social_handle }}</p>
                    @endif
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $creator->bio ?: 'Creator partner' }}</p>
                    <p class="mt-3 text-xs text-slate-500">{{ $creator->followers_count }} followers</p>
                    @if ($creator->campaigns->isNotEmpty())
                        <div class="mt-4 border-t border-slate-100 pt-4">
                            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Active campaign</p>
                            <p class="mt-1 font-semibold text-slate-800">{{ $creator->campaigns->first()->name }}</p>
                            <p class="mt-2 text-xs text-slate-500">{{ $creator->campaigns->first()->disclosure_text }}</p>
                        </div>
                    @endif
                    @auth
                        @if (auth()->user()->role === 'customer' && $creator->user_id !== auth()->id())
                            <form method="POST" action="{{ route('creators.follow', $creator) }}" class="mt-5">
                                @csrf
                                <button class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Follow creator</button>
                            </form>
                        @endif
                    @endauth
                </article>
            @empty
                <p class="rounded-xl bg-slate-50 p-5 text-sm text-slate-600">No approved creator profiles are available yet.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $creators->links() }}</div>
    </section>
@endsection
