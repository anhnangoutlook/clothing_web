@extends('frontend.layouts.master')

@section('title', __('shop.settings_page.title').' — Fashion')

@section('content')
@php($settings = auth()->user()->settings ?? [])
<section class="mx-auto max-w-3xl px-5 py-12">
    <a href="{{ route('profile.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a><h1 class="mt-3 text-3xl font-semibold">{{ __('shop.settings_page.title') }}</h1>
    <form method="POST" action="{{ route('profile.settings.update') }}" class="mt-7 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">@csrf @method('PUT')
        <label class="flex items-center justify-between gap-4 border-b border-slate-100 py-5"><span><strong class="block text-sm">{{ __('shop.settings_page.language') }}</strong><span class="mt-1 block text-xs text-slate-500">{{ __('shop.settings_page.language_description') }}</span></span><select name="language" class="rounded-xl border border-slate-200 bg-white px-4 py-2"><option value="English" @selected(($settings['language'] ?? 'English') === 'English')>{{ __('shop.settings_page.english') }}</option><option value="Khmer" @selected(($settings['language'] ?? '') === 'Khmer')>{{ __('shop.settings_page.khmer') }}</option></select></label>
        @foreach ([['offers_push','shop.settings_page.offers_push'],['offers_email','shop.settings_page.offers_email'],['offers_sms','shop.settings_page.offers_sms'],['offers_whatsapp','shop.settings_page.offers_whatsapp']] as [$field,$label])
            <label class="flex items-center justify-between gap-4 border-b border-slate-100 py-5"><span><strong class="block text-sm">{{ __($label) }}</strong><span class="mt-1 block text-xs text-slate-500">{{ __('shop.settings_page.offers_description') }}</span></span><span class="relative inline-flex h-6 w-11 shrink-0"><input type="hidden" name="{{ $field }}" value="0"><input type="checkbox" name="{{ $field }}" value="1" @checked($settings[$field] ?? false) class="peer sr-only"><span class="absolute inset-0 rounded-full bg-slate-300 transition peer-checked:bg-emerald-500"></span><span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5"></span></span></label>
        @endforeach
        <div class="mt-6 flex justify-end"><button class="rounded-full bg-orange-500 px-7 py-3 font-semibold text-white">{{ __('shop.settings_page.save') }}</button></div>
    </form>
</section>
@endsection
