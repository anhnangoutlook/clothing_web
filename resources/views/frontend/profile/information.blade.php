@extends('frontend.layouts.master')

@section('title', __('shop.profile.account_information_title').' — Fashion')

@section('content')
@php($profileImagePath = auth()->user()->profile_image)
@php($profileImageUrl = $profileImagePath ? (str_starts_with($profileImagePath, 'http') ? $profileImagePath : route('profile.avatar', ['v' => sha1($profileImagePath)])) : null)
@php($profileInitial = strtoupper(substr(auth()->user()->name ?: 'U', 0, 1)))
<style>
    .account-information-page {
        max-width: 720px;
        margin: 32px auto;
        padding: 0 16px;
        box-sizing: border-box;
    }

    .account-information-header {
        margin-bottom: 24px;
    }

    .account-information-back {
        color: #6b7280;
        font-size: 20px;
        text-decoration: none;
    }

    .account-information-back:hover {
        color: #111827;
    }

    .account-information-title {
        margin: 14px 0 6px;
        color: #111827;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.2;
    }

    .account-information-card {
        padding: 32px;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    }

    .account-avatar-section {
        display: flex;
        align-items: center;
        gap: 18px;
        padding-bottom: 24px;
        border-bottom: 1px solid #f3f4f6;
    }

    .account-avatar {
        display: flex;
        width: 72px;
        height: 72px;
        flex: 0 0 72px;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        border-radius: 50%;
        background: #fff7ed;
        color: #c2410c;
        font-size: 24px;
        font-weight: 700;
        padding: 0;
        cursor: pointer;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .account-avatar:hover {
        border-color: #fdba74;
    }

    .account-avatar:focus-visible {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    .account-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .account-avatar img[hidden],
    .account-avatar-initial[hidden] {
        display: none;
    }

    .account-avatar-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 0, 0, 0.5);
        color: #ffffff;
        opacity: 0;
        pointer-events: none;
        transition: opacity 200ms ease;
    }

    .account-avatar:hover .account-avatar-overlay,
    .account-avatar:focus-visible .account-avatar-overlay,
    .account-avatar:focus-within .account-avatar-overlay {
        opacity: 1;
    }

    .account-avatar-overlay svg {
        width: 28px;
        height: 28px;
        filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.35));
    }

    .account-photo-input {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        clip-path: inset(50%);
        white-space: nowrap;
    }

    .account-information-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 18px;
        padding-top: 24px;
    }

    .account-information-field {
        display: grid;
        min-width: 0;
        gap: 6px;
    }

    .account-information-field-full {
        grid-column: 1 / -1;
    }

    .account-information-label {
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .account-information-field input,
    .account-information-field select {
        width: 100%;
        height: 44px;
        box-sizing: border-box;
        padding: 0 14px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background: #ffffff;
        color: #111827;
        font: inherit;
        font-size: 14px;
        text-align: left;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .account-information-field input:focus,
    .account-information-field select:focus {
        border-color: #ea580c;
        outline: none;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    .account-phone-control {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .account-phone-country {
        position: relative;
        width: 136px;
        flex: 0 0 136px;
    }

    .account-phone-flag {
        display: inline-flex;
        width: 22px;
        height: 16px;
        flex: 0 0 22px;
        align-items: center;
        justify-content: center;
        object-fit: contain;
    }

    .account-country-trigger {
        display: flex;
        width: 100%;
        height: 44px;
        align-items: center;
        gap: 8px;
        box-sizing: border-box;
        padding: 0 34px 0 10px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background: #ffffff;
        color: #111827;
        cursor: pointer;
        font: inherit;
        font-size: 14px;
        text-align: left;
        position: relative;
    }

    .account-country-trigger:hover,
    .account-country-trigger:focus-visible,
    .account-country-trigger[aria-expanded="true"] {
        border-color: #ea580c;
        outline: none;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    .account-country-trigger::after {
        position: absolute;
        right: 12px;
        width: 7px;
        height: 7px;
        border-right: 1.5px solid #6b7280;
        border-bottom: 1.5px solid #6b7280;
        content: "";
        transform: translateY(-2px) rotate(45deg);
        transition: transform 150ms ease;
    }

    .account-country-trigger[aria-expanded="true"]::after {
        transform: translateY(2px) rotate(225deg);
    }

    .account-country-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        z-index: 30;
        width: 184px;
        max-height: 260px;
        overflow-y: auto;
        padding: 6px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
    }

    .account-country-menu[hidden] {
        display: none;
    }

    .account-country-option {
        display: flex;
        width: 100%;
        height: 38px;
        align-items: center;
        gap: 8px;
        box-sizing: border-box;
        padding: 0 8px;
        border: 0;
        border-radius: 7px;
        background: #ffffff;
        color: #111827;
        cursor: pointer;
        font: inherit;
        font-size: 13px;
        text-align: left;
    }

    .account-country-option:hover,
    .account-country-option:focus-visible,
    .account-country-option[aria-selected="true"] {
        background: #fff7ed;
        outline: none;
    }

    .account-country-option-code {
        color: #6b7280;
        margin-left: auto;
    }

    .account-gender-dropdown {
        position: relative;
    }

    .account-gender-trigger {
        display: flex;
        width: 100%;
        height: 44px;
        align-items: center;
        gap: 8px;
        box-sizing: border-box;
        padding: 0 34px 0 14px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background: #ffffff;
        color: #111827;
        cursor: pointer;
        font: inherit;
        font-size: 14px;
        text-align: left;
        position: relative;
    }

    .account-gender-trigger:hover,
    .account-gender-trigger:focus-visible,
    .account-gender-trigger[aria-expanded="true"] {
        border-color: #ea580c;
        outline: none;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    .account-gender-trigger::after {
        position: absolute;
        right: 12px;
        width: 7px;
        height: 7px;
        border-right: 1.5px solid #6b7280;
        border-bottom: 1.5px solid #6b7280;
        content: "";
        transform: translateY(-2px) rotate(45deg);
        transition: transform 150ms ease;
    }

    .account-gender-trigger[aria-expanded="true"]::after {
        transform: translateY(2px) rotate(225deg);
    }

    .account-gender-icon {
        display: inline-flex;
        width: 18px;
        height: 18px;
        flex: 0 0 18px;
        align-items: center;
        justify-content: center;
        color: #6b7280;
    }

    .account-gender-icon svg {
        width: 18px;
        height: 18px;
    }

    .account-gender-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        z-index: 40;
        width: 100%;
        padding: 6px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
    }

    .account-gender-menu[hidden] {
        display: none;
    }

    .account-gender-option {
        display: flex;
        width: 100%;
        height: 38px;
        align-items: center;
        gap: 8px;
        box-sizing: border-box;
        padding: 0 8px;
        border: 0;
        border-radius: 7px;
        background: #ffffff;
        color: #111827;
        cursor: pointer;
        font: inherit;
        font-size: 13px;
        text-align: left;
    }

    .account-gender-option:hover,
    .account-gender-option:focus-visible,
    .account-gender-option[aria-selected="true"] {
        background: #fff7ed;
        outline: none;
    }

    .account-phone-control input {
        min-width: 0;
        flex: 1;
    }

    .account-verify-link {
        display: inline-flex;
        height: 44px;
        min-height: 44px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        padding: 0 16px;
        border: 1px solid #fed7aa;
        border-radius: 9999px;
        background: #fff7ed;
        color: #c2410c;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 150ms ease, border-color 150ms ease;
    }

    .account-verify-link:hover {
        border-color: #fdba74;
        background: #ffedd5;
    }

    .account-information-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #f3f4f6;
    }

    .account-save-button {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        padding: 0 22px;
        border: 0;
        border-radius: 9999px;
        background: #111827;
        color: #ffffff;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background-color 150ms ease, opacity 150ms ease;
    }

    .account-save-button:hover:not(:disabled) {
        background: #ea580c;
    }

    .account-save-button:disabled {
        cursor: wait;
        opacity: 0.7;
    }

    @media (max-width: 600px) {
        .account-information-page {
            margin: 24px auto;
        }

        .account-information-title {
            font-size: 26px;
        }

        .account-information-card {
            padding: 20px;
        }

        .account-information-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .account-information-field-full {
            grid-column: auto;
        }

        .account-phone-control {
            flex-wrap: wrap;
        }

        .account-phone-control input {
            order: 2;
            width: 100%;
            flex-basis: 100%;
        }

        .account-verify-link {
            order: 3;
        }
    }
</style>

<section class="account-information-page">
    <header class="account-information-header">
        <a href="{{ route('profile.index') }}" class="account-information-back inline-flex" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a>
        <h1 class="account-information-title">{{ __('shop.profile.account_information_title') }}</h1>
    </header>

    <form method="POST" action="{{ route('profile.information.update') }}" enctype="multipart/form-data" class="account-information-card" data-profile-information-form>
        @csrf
        @method('PUT')

        <div class="account-avatar-section">
            <input id="profile-image-input" class="account-photo-input" type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-avatar-input>
            <button type="button" class="account-avatar relative overflow-hidden rounded-full group cursor-pointer" data-avatar-trigger aria-label="{{ __('shop.profile.profile_photo') }}">
                <img data-avatar-preview src="{{ $profileImageUrl ?? '' }}" alt="{{ __('shop.profile.profile_photo') }}" @if (!$profileImageUrl) hidden @endif>
                <span data-avatar-initial @if ($profileImageUrl) hidden @endif>{{ $profileInitial }}</span>
                <span class="account-avatar-overlay" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.5 5H9.5L8 7H5.5A2.5 2.5 0 0 0 3 9.5v7A2.5 2.5 0 0 0 5.5 19h13a2.5 2.5 0 0 0 2.5-2.5v-7A2.5 2.5 0 0 0 18.5 7H16l-1.5-2Z"/>
                        <circle cx="12" cy="13" r="3.5"/>
                    </svg>
                </span>
            </button>
        </div>

        <div class="account-information-grid">
            <label class="account-information-field">
                <span class="account-information-label">{{ __('shop.profile.full_name') }}</span>
                <input name="name" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" required>
            </label>

            <div class="account-information-field">
                <span class="account-information-label">{{ __('shop.profile.gender') }}</span>
                @php($selectedGender = old('gender', auth()->user()->gender))
                @php($genderOptions = [
                    'male' => ['label' => __('shop.profile.male'), 'icon' => 'male'],
                    'female' => ['label' => __('shop.profile.female'), 'icon' => 'female'],
                    'other' => ['label' => __('shop.profile.other'), 'icon' => 'other'],
                ])
                <div class="account-gender-dropdown" data-gender-dropdown>
                    <input type="hidden" name="gender" value="{{ $selectedGender }}">
                    <button type="button" class="account-gender-trigger" data-gender-trigger aria-haspopup="listbox" aria-expanded="false">
                        <span class="account-gender-icon" data-gender-trigger-icon aria-hidden="true">
                            @if ($selectedGender === 'male')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="14" r="5"/><path d="M13.5 10.5 20 4"/><path d="M15 4h5v5"/></svg>
                            @elseif ($selectedGender === 'female')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M12 13v8"/><path d="M8.5 18h7"/></svg>
                            @elseif ($selectedGender === 'other')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M8 12h8"/></svg>
                            @endif
                        </span>
                        <span data-gender-trigger-label>{{ $selectedGender ? ($genderOptions[$selectedGender]['label'] ?? __('shop.profile.select')) : __('shop.profile.select') }}</span>
                    </button>
                    <div class="account-gender-menu" data-gender-menu role="listbox" hidden>
                        <button type="button" class="account-gender-option" role="option" aria-selected="{{ $selectedGender === '' ? 'true' : 'false' }}" data-gender-option data-gender-value="" data-gender-label="{{ __('shop.profile.select') }}">
                            <span class="account-gender-icon" aria-hidden="true"></span>
                            <span>{{ __('shop.profile.select') }}</span>
                        </button>
                        @foreach ($genderOptions as $value => $gender)
                            <button type="button" class="account-gender-option" role="option" aria-selected="{{ $selectedGender === $value ? 'true' : 'false' }}" data-gender-option data-gender-value="{{ $value }}" data-gender-label="{{ $gender['label'] }}">
                                <span class="account-gender-icon" aria-hidden="true">
                                    @if ($value === 'male')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="14" r="5"/><path d="M13.5 10.5 20 4"/><path d="M15 4h5v5"/></svg>
                                    @elseif ($value === 'female')
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M12 13v8"/><path d="M8.5 18h7"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M8 12h8"/></svg>
                                    @endif
                                </span>
                                <span>{{ $gender['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <label class="account-information-field">
                <span class="account-information-label">{{ __('shop.profile.birth_city') }}</span>
                @php($selectedCity = old('city', auth()->user()->city))
                <select name="city" autocomplete="address-level2">
                    <option value="">{{ __('shop.profile.select') }}</option>
                    @foreach ($cambodianProvinces as $province)
                        <option value="{{ $province }}" @selected($selectedCity === $province)>{{ $province }}</option>
                    @endforeach
                    @if ($selectedCity && ! in_array($selectedCity, $cambodianProvinces, true))
                        <option value="{{ $selectedCity }}" selected>{{ $selectedCity }}</option>
                    @endif
                </select>
            </label>

            <label class="account-information-field">
                <span class="account-information-label">{{ __('shop.profile.birth_date') }}</span>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', auth()->user()->date_of_birth?->format('Y-m-d')) }}">
            </label>

            <div class="account-information-field account-information-field-full">
                <label for="account-phone" class="account-information-label">{{ __('shop.profile.phone_number') }}</label>
                <div class="account-phone-control">
                    <div class="account-phone-country" data-country-dropdown>
                        <input type="hidden" name="country_code" value="{{ $selectedCountryCode }}" required>
                        <button type="button" class="account-country-trigger" data-country-trigger aria-haspopup="listbox" aria-expanded="false">
                            <img class="account-phone-flag" data-country-trigger-flag src="https://flagcdn.com/{{ $countryFlags[$selectedCountryCode] ?? 'kh' }}.svg" alt="" width="22" height="16">
                            <span data-country-trigger-code>{{ $selectedCountryCode }}</span>
                        </button>
                        <div class="account-country-menu" data-country-menu role="listbox" hidden>
                            @foreach ($countryCodes as $code => $label)
                                @php(preg_match('/([A-Z]{2})$/', $label, $countryMatch))
                                @php($countryCode = $countryMatch[1] ?? '')
                                <button type="button"
                                    class="account-country-option"
                                    role="option"
                                    aria-selected="{{ $selectedCountryCode === $code ? 'true' : 'false' }}"
                                    data-country-option
                                    data-dial-code="{{ $code }}"
                                    data-country-code="{{ $countryCode }}"
                                    data-flag="{{ $countryFlags[$code] ?? 'kh' }}">
                                    <img class="account-phone-flag" src="https://flagcdn.com/{{ $countryFlags[$code] ?? 'kh' }}.svg" alt="" width="22" height="16">
                                    <span>{{ $code }}</span>
                                    <span class="account-country-option-code">{{ $countryCode }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <input id="account-phone" type="tel" name="phone_number" value="{{ $localPhoneNumber }}" placeholder="12 345 678" inputmode="numeric" pattern="[0-9 ]*" autocomplete="tel-national">
                    <a href="{{ route('otp.verify') }}" class="account-verify-link">{{ __('shop.profile.verify') }}</a>
                </div>
            </div>
        </div>

        <div class="account-information-actions">
            <button type="submit" class="account-save-button" data-loading-label="{{ __('shop.profile.saving') }}">{{ __('shop.profile.save_changes') }}</button>
        </div>
    </form>
</section>

<script>
    (() => {
        const form = document.querySelector('[data-profile-information-form]');
        const input = document.querySelector('[data-avatar-input]');
        const avatarTrigger = document.querySelector('[data-avatar-trigger]');
        const phoneInput = document.querySelector('[name="phone_number"]');
        const countryDropdown = document.querySelector('[data-country-dropdown]');
        const preview = document.querySelector('[data-avatar-preview]');
        const initial = document.querySelector('[data-avatar-initial]');
        const allowedTypes = new Set(['image/jpeg', 'image/png', 'image/webp']);
        let previewUrl = null;

        if (!form || !input || !preview || !initial) {
            return;
        }

        avatarTrigger?.addEventListener('click', () => {
            input.click();
        });

        phoneInput?.addEventListener('input', () => {
            phoneInput.value = phoneInput.value.replace(/[^0-9 ]/g, '');
        });

        const genderDropdown = document.querySelector('[data-gender-dropdown]');
        if (genderDropdown) {
            const trigger = genderDropdown.querySelector('[data-gender-trigger]');
            const menu = genderDropdown.querySelector('[data-gender-menu]');
            const hiddenInput = genderDropdown.querySelector('input[name="gender"]');
            const triggerIcon = genderDropdown.querySelector('[data-gender-trigger-icon]');
            const triggerLabel = genderDropdown.querySelector('[data-gender-trigger-label]');

            const closeMenu = () => {
                menu.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
            };

            trigger.addEventListener('click', () => {
                const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                menu.hidden = isOpen;
                trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                if (!isOpen) {
                    menu.querySelector('[aria-selected="true"]')?.focus();
                }
            });

            genderDropdown.querySelectorAll('[data-gender-option]').forEach((option) => {
                option.addEventListener('click', () => {
                    hiddenInput.value = option.dataset.genderValue ?? '';
                    triggerLabel.textContent = option.dataset.genderLabel ?? '';
                    const optionIcon = option.querySelector('.account-gender-icon');
                    triggerIcon.innerHTML = optionIcon?.querySelector('svg')?.outerHTML ?? '';
                    genderDropdown.querySelectorAll('[data-gender-option]').forEach((item) => {
                        item.setAttribute('aria-selected', item === option ? 'true' : 'false');
                    });
                    closeMenu();
                    trigger.focus();
                });
            });

            document.addEventListener('click', (event) => {
                if (!genderDropdown.contains(event.target)) {
                    closeMenu();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeMenu();
                    trigger.focus();
                }
            });
        }

        if (countryDropdown) {
            const trigger = countryDropdown.querySelector('[data-country-trigger]');
            const menu = countryDropdown.querySelector('[data-country-menu]');
            const hiddenInput = countryDropdown.querySelector('input[name="country_code"]');
            const triggerFlag = countryDropdown.querySelector('[data-country-trigger-flag]');
            const triggerCode = countryDropdown.querySelector('[data-country-trigger-code]');

            const closeMenu = () => {
                menu.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
            };

            trigger.addEventListener('click', () => {
                const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                menu.hidden = isOpen;
                trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
                if (!isOpen) {
                    menu.querySelector('[aria-selected="true"]')?.focus();
                }
            });

            countryDropdown.querySelectorAll('[data-country-option]').forEach((option) => {
                option.addEventListener('click', () => {
                    const dialCode = option.dataset.dialCode;
                    const flag = option.dataset.flag;

                    hiddenInput.value = dialCode;
                    triggerCode.textContent = dialCode;
                    triggerFlag.src = `https://flagcdn.com/${flag}.svg`;
                    countryDropdown.querySelectorAll('[data-country-option]').forEach((item) => {
                        item.setAttribute('aria-selected', item === option ? 'true' : 'false');
                    });
                    closeMenu();
                    trigger.focus();
                });
            });

            document.addEventListener('click', (event) => {
                if (!countryDropdown.contains(event.target)) {
                    closeMenu();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeMenu();
                    trigger.focus();
                }
            });
        }

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) {
                return;
            }

            if (!allowedTypes.has(file.type) || file.size > 2 * 1024 * 1024) {
                input.value = '';
                window.showToast?.({
                    title: @js(__('shop.profile.invalid_photo_title')),
                    message: @js(__('shop.profile.invalid_photo_message')),
                    type: 'error',
                });
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
            preview.hidden = false;
            initial.hidden = true;
        });

        const showToast = (message, isError = false) => {
            window.showToast?.({
                title: isError ? @js(__('shop.profile.save_error_title')) : @js(__('shop.profile.save_success_title')),
                message,
                type: isError ? 'error' : 'success',
            });
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const button = form.querySelector('button[type="submit"]');
            const originalLabel = button?.textContent ?? @js(__('shop.profile.save_changes'));
            const headers = {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            };
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }
            if (button) {
                button.disabled = true;
                button.textContent = button.dataset.loadingLabel ?? @js(__('shop.profile.saving'));
            }

            try {
                const response = await fetch(form.action, {
                    method: form.method.toUpperCase(),
                    headers,
                    body: new FormData(form),
                });
                const contentType = response.headers.get('content-type') ?? '';
                const payload = contentType.includes('application/json') ? await response.json() : null;

                if (!response.ok) {
                    const firstError = Object.values(payload?.errors ?? {}).flat()[0];
                    throw new Error(firstError ?? payload?.message ?? @js(__('shop.profile.save_information_error')));
                }
                if (!payload) {
                    throw new Error(@js(__('shop.profile.unexpected_response')));
                }

                if (payload.profile_image_url) {
                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                        previewUrl = null;
                    }
                    preview.src = payload.profile_image_url;
                    preview.hidden = false;
                    initial.hidden = true;

                    const navbarAvatar = document.querySelector('.frontend-account-trigger [data-account-avatar]');
                    if (navbarAvatar) {
                        if (navbarAvatar instanceof HTMLImageElement) {
                            navbarAvatar.src = payload.profile_image_url;
                        } else {
                            const uploadedAvatar = document.createElement('img');
                            uploadedAvatar.className = 'frontend-account-avatar';
                            uploadedAvatar.dataset.accountAvatar = '';
                            uploadedAvatar.alt = '';
                            uploadedAvatar.src = payload.profile_image_url;
                            navbarAvatar.replaceWith(uploadedAvatar);
                        }
                    }
                }

                if (initial && !previewUrl) {
                    const name = form.elements.namedItem('name')?.value.trim();
                    if (!payload.profile_image_url) {
                        initial.textContent = name ? name.charAt(0).toUpperCase() : 'U';
                    }
                }
                if (payload.redirect_url) {
                    window.location.assign(payload.redirect_url);
                    return;
                }
                showToast(payload.message ?? @js(__('shop.profile.information_saved')));
            } catch (error) {
                showToast(error.message, true);
            } finally {
                if (button) {
                    button.disabled = false;
                    button.textContent = originalLabel;
                }
            }
        });

        window.addEventListener('pagehide', () => {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }
        }, { once: true });
    })();
</script>
@endsection
