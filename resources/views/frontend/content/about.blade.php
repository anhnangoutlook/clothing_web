@extends('frontend.layouts.master')

@section('title', __('shop.content.our_story').' '.$storeSettings->get('store_name', 'Fashion'))

@section('content')
<section class="mx-auto max-w-5xl px-5 py-16 lg:px-10">
    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">{{ __('shop.content.our_story') }}</p>
    <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900">{{ $storeSettings->get('store_name', 'Fashion') }}</h1>
    <div class="mt-8 rounded-3xl bg-slate-50 p-6 text-base leading-8 text-slate-700 sm:p-10">
        <p class="whitespace-pre-line">{{ $storeSettings->get('about_content', __('shop.content.about_default')) }}</p>
    </div>
</section>
@endsection
