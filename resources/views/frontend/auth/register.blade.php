@extends('frontend.layouts.master')

@section('title', __('app.auth.register_title').' — Fashion')

@section('content')
<section class="mx-auto max-w-xl px-5 py-14">
    <div class="rounded-3xl bg-slate-50 p-7 sm:p-10">
        <p class="text-xs font-bold uppercase tracking-[.25em] text-orange-600">{{ __('app.auth.register_eyebrow') }}</p><h1 class="mt-2 text-3xl font-semibold">{{ __('app.auth.register_title') }}</h1>
        <form method="POST" action="{{ route('register.store') }}" class="mt-8 grid gap-4 sm:grid-cols-2">@csrf
            <label class="text-sm font-medium">{{ __('app.auth.first_name') }}<input name="first_name" value="{{ old('first_name') }}" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('app.auth.last_name') }}<input name="last_name" value="{{ old('last_name') }}" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('app.auth.mobile_number') }}<input name="phone" value="{{ old('phone') }}" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('app.common.email') }}<input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('app.auth.country') }}<select name="country" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3"><option value="">{{ __('app.auth.select_country') }}</option><option value="Cambodia" @selected(old('country') === 'Cambodia')>{{ __('app.auth.country_cambodia') }}</option><option value="United States" @selected(old('country') === 'United States')>{{ __('app.auth.country_united_states') }}</option><option value="Thailand" @selected(old('country') === 'Thailand')>{{ __('app.auth.country_thailand') }}</option><option value="Other" @selected(old('country') === 'Other')>{{ __('shop.refunds.other') }}</option></select></label>
            <label class="text-sm font-medium">{{ __('app.auth.city') }}<input name="city" value="{{ old('city') }}" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('app.auth.password') }}<input type="password" name="password" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3"></label>
            <label class="text-sm font-medium">{{ __('app.auth.confirm_password') }}<input type="password" name="password_confirmation" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3"></label>
            <label class="sm:col-span-2 flex items-start gap-3 text-sm text-slate-600"><input type="checkbox" name="privacy_consent" value="1" required @checked(old('privacy_consent')) class="mt-1 accent-orange-500"><span>{{ __('app.auth.privacy_consent') }}</span></label>
            <button class="sm:col-span-2 mt-2 w-full rounded-full bg-orange-500 px-5 py-3.5 font-semibold text-white">{{ __('app.auth.create_account') }}</button>
        </form>
        <div class="my-6 flex items-center gap-4 text-sm text-slate-400"><span class="h-px flex-1 bg-slate-200"></span><span>{{ __('app.common.or') }}</span><span class="h-px flex-1 bg-slate-200"></span></div>
        <a href="{{ route('auth.google') }}" style="display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 12px 16px; border-radius: 9999px; background-color: #ffffff; color: #111827; border: 1px solid #d1d5db; font-weight: 600; text-decoration: none;">
            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg"><path fill="#4285F4" d="M43.6 24.5c0-1.6-.1-3.2-.4-4.7H24v8.9h11c-.5 2.9-2.2 5.4-4.7 7.1v5.8h7.6c4.5-4.1 7.1-10.1 7.1-17.1z"/><path fill="#34A853" d="M24 44c6.5 0 12-2.2 16-6l-7.6-5.8c-2.1 1.4-4.8 2.3-8.4 2.3-6.4 0-11.8-4.3-13.8-10.1H2.4v6C6.4 38.5 14.5 44 24 44z"/><path fill="#FBBC05" d="M10.2 24.4a14.8 14.8 0 0 1 0-9.1v-6H2.4a24 24 0 0 0 0 21.1l7.8-6z"/><path fill="#EA4335" d="M24 9.5c3.5 0 6.7 1.2 9.2 3.6l6.9-6.9C35.9 2.3 30.5 0 24 0 14.5 0 6.4 5.5 2.4 13.3l7.8 6C12.2 13.8 17.6 9.5 24 9.5z"/></svg>
            <span>{{ __('app.auth.continue_google') }}</span>
        </a>
        <p class="mt-6 text-center text-sm text-slate-500">{{ __('app.auth.already_registered') }} <a class="font-semibold text-orange-600" href="{{ route('login') }}">{{ __('app.auth.login') }}</a></p>
    </div>
</section>
@endsection
