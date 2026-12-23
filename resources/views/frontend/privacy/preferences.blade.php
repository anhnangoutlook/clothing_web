@extends('frontend.layouts.master')

@section('title', 'Privacy preferences')

@section('content')
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">{{ __('app.privacy.page_title') }}</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">{{ __('app.privacy.page_description') }} {{ __('app.privacy.essential_notice') }}</p>

            @auth
                <div class="mt-6 flex flex-wrap items-end justify-between gap-4 rounded-xl bg-slate-50 p-4">
                    <form method="GET" action="{{ route('privacy.preferences') }}" class="flex items-center gap-3 text-sm">
                        <label for="privacy-scope" class="font-semibold">{{ __('app.privacy.saved_to') }}</label>
                        <select id="privacy-scope" name="scope" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                            <option value="account" @selected($scope === 'account')>{{ __('app.privacy.account') }}</option>
                            <option value="device" @selected($scope === 'device')>{{ __('app.privacy.device') }}</option>
                        </select>
                    </form>
                    <form method="POST" action="{{ route('privacy.preferences.merge-device') }}" class="flex flex-wrap items-center gap-3 text-sm">
                        @csrf
                        <label class="flex items-start gap-2 text-slate-700"><input type="checkbox" name="merge_device_preferences" value="1" required class="mt-1 accent-orange-600"><span>{{ __('app.privacy.merge_device') }}</span></label>
                        <button class="rounded-lg border border-slate-300 px-3 py-2 font-semibold text-slate-700">{{ __('app.privacy.merge_button') }}</button>
                    </form>
                </div>
            @endauth

            <form method="POST" action="{{ route('privacy.preferences.update') }}" class="mt-8 space-y-7">
                @csrf
                @method('PUT')
                @auth
                    <input type="hidden" name="scope" value="{{ $scope }}">
                @else
                    <input type="hidden" name="scope" value="device">
                    <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-600">{{ __('app.privacy.device_notice') }}</p>
                @endauth

                <div class="grid gap-5">
                    @foreach ($purposes as $purpose => $channels)
                        <fieldset class="rounded-2xl border border-slate-200 p-5">
                            <legend class="px-2 text-sm font-bold capitalize text-slate-900">{{ __('app.privacy.purposes.'.$purpose) }}</legend>
                            <div class="mt-2 grid gap-3 sm:grid-cols-2">
                                @foreach ($channels as $channel)
                                    @php($key = $purpose.'.'.$channel)
                                    @php($defaultGranted = $scope === 'account' && $purpose === 'analytics' && $channel === 'web' && auth()->user()?->analytics_consent)
                                    <label class="flex items-center justify-between gap-4 rounded-xl bg-slate-50 px-4 py-3 text-sm">
                                        <span class="capitalize text-slate-700">{{ __('app.privacy.channels.'.$channel) }}</span>
                                        <input type="hidden" name="preferences[{{ $loop->parent->index }}_{{ $loop->index }}][purpose]" value="{{ $purpose }}">
                                        <input type="hidden" name="preferences[{{ $loop->parent->index }}_{{ $loop->index }}][channel]" value="{{ $channel }}">
                                        <input type="hidden" name="preferences[{{ $loop->parent->index }}_{{ $loop->index }}][granted]" value="0">
                                        <input type="checkbox" name="preferences[{{ $loop->parent->index }}_{{ $loop->index }}][granted]" value="1"
                                            @checked(old("preferences.{$loop->parent->index}_{$loop->index}.granted", $preferences->get($key)?->granted ?? $defaultGranted))
                                            class="h-4 w-4 accent-orange-600">
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>

                @error('preferences.*.channel')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                <div class="flex flex-wrap gap-3">
                    <button class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white">{{ __('app.privacy.save') }}</button>
                    <a href="{{ route('home') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700">{{ __('app.privacy.return') }}</a>
                </div>
            </form>
        </div>
    </section>
@endsection
