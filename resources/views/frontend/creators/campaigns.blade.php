@extends('frontend.layouts.master')

@section('title', 'Creator campaigns')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <h1 class="text-2xl font-bold text-slate-900">Creator campaign portal</h1>
        @if ($profile === null)
            <p class="mt-4 rounded-xl bg-slate-50 p-5 text-sm text-slate-600">Submit a creator application before campaign terms can be reviewed. <a class="font-semibold underline" href="{{ route('creator.application') }}">Apply here</a>.</p>
        @else
            <p class="mt-2 text-sm text-slate-600">Profile review: <strong class="capitalize">{{ str_replace('_', ' ', $profile->status) }}</strong></p>
            <div class="mt-6 grid gap-4">
                @forelse ($campaigns as $campaign)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="font-bold text-slate-900">{{ $campaign->name }}</h2>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold capitalize">{{ str_replace('_', ' ', $campaign->status) }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-700"><strong>Brief:</strong> {{ $campaign->brief }}</p>
                        <p class="mt-2 text-sm text-slate-700"><strong>Terms:</strong> {{ $campaign->terms }}</p>
                        <p class="mt-2 text-sm text-slate-700"><strong>Required disclosure:</strong> {{ $campaign->disclosure_text }}</p>
                        @if (in_array($campaign->status, ['draft', 'pending_review'], true) && $profile->status === 'approved' && $campaign->terms_accepted_at === null)
                            <form method="POST" action="{{ route('creator.campaigns.accept', $campaign) }}" class="mt-4">
                                @csrf
                                <label class="flex items-start gap-3 text-sm text-slate-700"><input type="checkbox" name="terms_accepted" value="1" required class="mt-1 accent-orange-600"><span>I accept these campaign terms and will use the required disclosure.</span></label>
                                <button class="mt-3 rounded-xl bg-orange-600 px-4 py-2 text-sm font-semibold text-white">Accept terms</button>
                            </form>
                        @endif
                        @if ($campaign->status === 'published')
                            @foreach ($campaign->referralCodes as $referralCode)
                                <p class="mt-4 text-sm">Share link: <a class="break-all font-semibold text-orange-700 underline" href="{{ route('referral.visit', $referralCode->code) }}">{{ route('referral.visit', $referralCode->code) }}</a></p>
                            @endforeach
                        @endif
                    </article>
                @empty
                    <p class="rounded-xl bg-slate-50 p-5 text-sm text-slate-600">There are no campaigns assigned to this profile yet.</p>
                @endforelse
            </div>
        @endif
    </section>
@endsection
