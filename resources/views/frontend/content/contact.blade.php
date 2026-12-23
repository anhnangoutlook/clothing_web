@extends('frontend.layouts.master')

@section('title', __('shop.content.contact_title'))

@section('content')
<section class="mx-auto grid max-w-6xl gap-10 px-5 py-14 lg:grid-cols-[0.8fr_1.2fr] lg:px-10">
    <div><p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">{{ __('shop.content.help_eyebrow') }}</p><h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900">{{ __('shop.content.get_in_touch') }}</h1><p class="mt-4 leading-7 text-slate-600">{{ __('shop.content.send_message') }}</p>
        @if ($storeSettings->get('contact_email'))<a href="mailto:{{ $storeSettings->get('contact_email') }}" class="mt-6 block text-sm font-medium text-slate-800">{{ $storeSettings->get('contact_email') }}</a>@endif
        @if ($storeSettings->get('contact_phone'))<a href="tel:{{ $storeSettings->get('contact_phone') }}" class="mt-2 block text-sm font-medium text-slate-800">{{ $storeSettings->get('contact_phone') }}</a>@endif
        @if ($storeSettings->get('contact_address'))<p class="mt-2 text-sm text-slate-600">{{ $storeSettings->get('contact_address') }}</p>@endif
    </div>
    <form method="POST" action="{{ route('contact.store') }}" class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="text-sm font-medium">{{ __('shop.content.name') }}<input name="name" value="{{ old('name') }}" required maxlength="120" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('shop.content.email') }}<input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('shop.content.phone') }}<input name="phone" value="{{ old('phone') }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('shop.content.subject') }}<input name="subject" value="{{ old('subject') }}" required maxlength="180" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></label>
            <label class="text-sm font-medium sm:col-span-2">{{ __('shop.content.message') }}<textarea name="message" rows="6" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">{{ old('message') }}</textarea></label>
        </div>
        <button class="mt-5 rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white">{{ __('shop.content.send') }}</button>
    </form>
</section>
@endsection
