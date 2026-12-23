@extends('frontend.layouts.master')

@section('title', 'Creator application')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">Creator partner application</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">Applications are reviewed before campaigns can be created or published. Any sponsored content must use a clear disclosure.</p>
            @if ($profile)
                <p class="mt-4 rounded-xl bg-slate-50 p-3 text-sm text-slate-700">Application status: <strong class="capitalize">{{ str_replace('_', ' ', $profile->status) }}</strong></p>
                <a class="mt-3 inline-block text-sm font-semibold text-orange-700 underline" href="{{ route('creator.campaigns') }}">Open creator campaign portal</a>
            @endif
            <form method="POST" action="{{ route('creator.application.store') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
                @csrf
                <label class="text-sm font-medium text-slate-700">Public creator name
                    <input name="public_name" value="{{ old('public_name', $profile?->public_name) }}" required maxlength="120" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                </label>
                <label class="text-sm font-medium text-slate-700">Social handle
                    <input name="social_handle" value="{{ old('social_handle', $profile?->social_handle) }}" maxlength="120" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                </label>
                <label class="text-sm font-medium text-slate-700 sm:col-span-2">Website URL
                    <input type="url" name="website_url" value="{{ old('website_url', $profile?->website_url) }}" maxlength="255" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">
                </label>
                <label class="text-sm font-medium text-slate-700 sm:col-span-2">Bio
                    <textarea name="bio" rows="3" maxlength="2000" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">{{ old('bio', $profile?->bio) }}</textarea>
                </label>
                <label class="text-sm font-medium text-slate-700 sm:col-span-2">Disclosure statement for sponsored content
                    <textarea name="disclosure_text" rows="3" required maxlength="1000" class="mt-2 w-full rounded-xl border border-slate-300 px-4 py-3">{{ old('disclosure_text', $profile?->disclosure_text ?: 'This post contains a paid partnership with the store.') }}</textarea>
                </label>
                <label class="flex items-start gap-3 text-sm leading-6 text-slate-700 sm:col-span-2">
                    <input type="checkbox" name="terms_accepted" value="1" required class="mt-1 accent-orange-600">
                    <span>I agree to the creator partner terms, use clear sponsorship disclosures, and submit campaigns for approval before publishing.</span>
                </label>
                <button class="justify-self-start rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white">Submit application</button>
            </form>
        </div>
    </section>
@endsection
