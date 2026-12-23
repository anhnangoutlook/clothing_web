@extends('frontend.layouts.master')

@section('title', __('shop.addresses.title').' — Fashion')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush

@section('content')
<style>
    #account-address-map {
        height: 360px;
        width: 100%;
        border-radius: 14px;
        z-index: 0;
    }
    .address-dialog {
        opacity: 0;
        transform: translateY(12px) scale(.98);
        transition: opacity 180ms ease, transform 180ms ease;
    }
    .address-dialog.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .address-mode-panel {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        transform: translateY(-8px);
        transition: max-height 280ms ease, opacity 200ms ease, transform 200ms ease;
    }
    .address-mode-panel.is-active {
        max-height: 1000px;
        opacity: 1;
        transform: translateY(0);
    }
    @media (prefers-reduced-motion: reduce) {
        .address-dialog,
        .address-mode-panel {
            transition: none;
        }
    }
</style>
<section class="mx-auto max-w-[1280px] px-5 py-10 lg:px-10">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('profile.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a>
            <h1 class="mt-3 text-3xl font-semibold">{{ __('shop.addresses.title') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.addresses.description') }}</p>
        </div>
        <button type="button" data-add-address class="rounded-full bg-orange-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-600">{{ __('shop.addresses.add') }}</button>
    </div>
    <div data-address-list data-store-url="{{ route('profile.addresses.store') }}" data-update-url="{{ route('profile.addresses.update', ['address' => '__ADDRESS__']) }}" data-delete-url="{{ route('profile.addresses.destroy', ['address' => '__ADDRESS__']) }}" data-default-url="{{ route('profile.addresses.default', ['address' => '__ADDRESS__']) }}" class="mt-7 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($addresses as $address)
            <article data-address-card data-address-id="{{ $address->id }}" class="rounded-2xl border {{ $address->is_default ? 'border-orange-200 bg-orange-50/40' : 'border-slate-200 bg-white' }} p-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $address->label }}</span>
                    @if ($address->is_default)
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">{{ __('shop.addresses.default') }}</span>
                    @endif
                </div>
                <h2 class="mt-4 font-semibold text-slate-900">{{ $address->recipient_name }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $address->phone }}</p>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ collect([$address->address_line, $address->district_khan, $address->province_city])->filter()->implode(', ') }}</p>
                @if ($address->latitude !== null && $address->longitude !== null)
                    <a href="https://www.google.com/maps?q={{ $address->latitude }},{{ $address->longitude }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-semibold text-emerald-700">{{ __('shop.addresses.view_map') }}</a>
                @endif
                <div class="mt-5 flex flex-wrap gap-2 border-t border-slate-200 pt-4">
                    @unless ($address->is_default)
                        <button type="button" data-address-action="default" data-address-id="{{ $address->id }}" class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800 hover:bg-emerald-100">{{ __('shop.addresses.set_default') }}</button>
                    @endunless
                    <button type="button" data-address-action="edit" data-address-id="{{ $address->id }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:border-slate-400">{{ __('shop.addresses.edit') }}</button>
                    <button type="button" data-address-action="delete" data-address-id="{{ $address->id }}" class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50">{{ __('shop.addresses.delete') }}</button>
                </div>
            </article>
        @empty
            <p data-address-empty class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 md:col-span-2 xl:col-span-3">{{ __('shop.addresses.empty') }}</p>
        @endforelse
    </div>
</section>
<div data-address-modal hidden class="fixed inset-0 z-[120] grid place-items-center overflow-y-auto bg-slate-950/50 p-4">
    <section role="dialog" aria-modal="true" aria-labelledby="address-modal-title" data-address-dialog class="address-dialog my-auto max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
        <header class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4 sm:px-7">
            <div>
                <h2 id="address-modal-title" data-address-modal-title class="text-xl font-semibold">{{ __('shop.addresses.add') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('shop.addresses.dialog_description') }}</p>
            </div>
            <button type="button" data-close-address aria-label="{{ __('shop.addresses.close') }}" class="grid h-10 w-10 place-items-center rounded-full text-2xl text-slate-500 hover:bg-slate-100">×</button>
        </header>
        <form method="POST" action="{{ route('profile.addresses.store') }}" data-address-form data-store-url="{{ route('profile.addresses.store') }}" data-update-url="{{ route('profile.addresses.update', ['address' => '__ADDRESS__']) }}" novalidate class="space-y-5 p-5 sm:p-7">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-medium text-slate-700">{{ __('shop.addresses.label') }}
                    <input type="text" name="label" value="Home" required maxlength="30" placeholder="{{ __('shop.addresses.label_placeholder') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3">
                </label>
                <label class="text-sm font-medium text-slate-700">{{ __('shop.addresses.recipient_name') }}
                    <input name="recipient_name" value="{{ auth()->user()->name ?? '' }}" required maxlength="160" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
                </label>
                <label class="text-sm font-medium text-slate-700 sm:col-span-2">{{ __('shop.addresses.phone') }}
                    <input name="phone" value="{{ auth()->user()->phone ?? '' }}" required maxlength="30" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
                </label>
            </div>
            <div class="flex gap-2 rounded-xl bg-slate-100 p-1">
                <button type="button" data-address-mode="manual" aria-selected="true" class="flex-1 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 shadow-sm">{{ __('shop.addresses.manual') }}</button>
                <button type="button" data-address-mode="map" aria-selected="false" class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-600">{{ __('shop.addresses.pick_map') }}</button>
            </div>
            <section data-address-mode-panel="manual" class="address-mode-panel is-active">
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-medium text-slate-700">{{ __('shop.addresses.province_city') }}
                        <select name="province_city" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3">
                            @foreach ($provinces as $province)
                                <option value="{{ $province }}" @selected($province === 'Phnom Penh')>{{ $province }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-medium text-slate-700">{{ __('shop.addresses.district_khan') }}
                        <input name="district_khan" maxlength="120" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
                    </label>
                    <label class="text-sm font-medium text-slate-700 sm:col-span-2">{{ __('shop.addresses.street_house') }}
                        <textarea name="address_line" rows="3" required maxlength="1000" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3"></textarea>
                    </label>
                </div>
            </section>
            <section data-address-mode-panel="map" hidden class="address-mode-panel">
                <div class="flex flex-wrap gap-2">
                    <input type="search" data-address-search placeholder="{{ __('shop.checkout.search_place') }}" class="min-w-[220px] flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm">
                    <button type="button" data-address-gps class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('shop.checkout.use_current_location') }}</button>
                </div>
                <div data-address-search-results class="mt-2 grid gap-1"></div>
                <p data-address-map-status role="status" aria-live="polite" class="mt-3 min-h-5 text-xs text-slate-500">{{ __('shop.checkout.move_pin') }}</p>
                <div id="account-address-map" class="mt-3" aria-label="{{ __('shop.checkout.choose_delivery_location') }}"></div>
            </section>
            <div class="flex items-start gap-3 rounded-xl border border-slate-200 p-4">
                <input type="hidden" name="is_default" value="0">
                <input type="checkbox" name="is_default" value="1" class="mt-0.5 h-4 w-4 accent-orange-500">
                <span class="text-sm"><span class="block font-semibold text-slate-800">{{ __('shop.addresses.set_default_title') }}</span><span class="mt-1 block text-xs text-slate-500">{{ __('shop.addresses.set_default_description') }}</span></span>
            </div>
            <input type="hidden" name="latitude">
            <input type="hidden" name="longitude">
            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" data-close-address class="rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">{{ __('shop.addresses.cancel') }}</button>
                <button type="submit" data-address-save class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">{{ __('shop.addresses.save') }}</button>
            </div>
        </form>
    </section>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const addressList = document.querySelector('[data-address-list]');
        const modal = document.querySelector('[data-address-modal]');
        const dialog = document.querySelector('[data-address-dialog]');
        const form = document.querySelector('[data-address-form]');
        const title = document.querySelector('[data-address-modal-title]');
        const modeButtons = Array.from(document.querySelectorAll('[data-address-mode]'));
        const modePanels = Array.from(document.querySelectorAll('[data-address-mode-panel]'));
        const searchInput = document.querySelector('[data-address-search]');
        const searchResults = document.querySelector('[data-address-search-results]');
        const mapStatus = document.querySelector('[data-address-map-status]');
        const provinceSelect = form.elements.namedItem('province_city');
        const addressLine = form.elements.namedItem('address_line');
        const districtInput = form.elements.namedItem('district_khan');
        const latitudeInput = form.elements.namedItem('latitude');
        const longitudeInput = form.elements.namedItem('longitude');
        let addressRecords = @json($addressData);
        let addressMap = null;
        let addressMarker = null;
        let searchTimer = null;
        let searchController = null;
        let reverseRequestId = 0;
        let editingAddressId = null;

        const showToast = (message, type = 'success') => window.AppToast?.show(message, type);
        const fullAddress = (address) => [address.address_line, address.district_khan, address.province_city].filter(Boolean).join(', ');
        const makeElement = (tagName, className, text) => {
            const element = document.createElement(tagName);
            element.className = className;
            if (text !== undefined) {
                element.textContent = text;
            }
            return element;
        };
        const makeActionButton = (label, action, addressId, className) => {
            const button = makeElement('button', className, label);
            button.type = 'button';
            button.dataset.addressAction = action;
            button.dataset.addressId = String(addressId);
            return button;
        };
        const createAddressCard = (address) => {
            const card = makeElement('article', `rounded-2xl border ${address.is_default ? 'border-orange-200 bg-orange-50/40' : 'border-slate-200 bg-white'} p-5`);
            card.dataset.addressCard = '';
            card.dataset.addressId = String(address.id);
            const badges = makeElement('div', 'flex flex-wrap items-center gap-2');
            badges.append(makeElement('span', 'rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700', address.label));
            if (address.is_default) {
                badges.append(makeElement('span', 'rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800', @js(__('shop.addresses.default'))));
            }
            card.append(
                badges,
                makeElement('h2', 'mt-4 font-semibold text-slate-900', address.recipient_name),
                makeElement('p', 'mt-1 text-sm text-slate-600', address.phone),
                makeElement('p', 'mt-3 text-sm leading-6 text-slate-600', fullAddress(address)),
            );
            if (address.latitude !== null && address.longitude !== null) {
                const mapLink = makeElement('a', 'mt-3 inline-block text-sm font-semibold text-emerald-700', @js(__('shop.addresses.view_map')));
                mapLink.href = `https://www.google.com/maps?q=${encodeURIComponent(`${address.latitude},${address.longitude}`)}`;
                mapLink.target = '_blank';
                mapLink.rel = 'noopener noreferrer';
                card.append(mapLink);
            }
            const actions = makeElement('div', 'mt-5 flex flex-wrap gap-2 border-t border-slate-200 pt-4');
            if (!address.is_default) {
                actions.append(makeActionButton(@js(__('shop.addresses.set_default')), 'default', address.id, 'rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800 hover:bg-emerald-100'));
            }
            actions.append(
                makeActionButton(@js(__('shop.addresses.edit')), 'edit', address.id, 'rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:border-slate-400'),
                makeActionButton(@js(__('shop.addresses.delete')), 'delete', address.id, 'rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-50'),
            );
            card.append(actions);

            return card;
        };
        const renderAddresses = () => {
            addressList.replaceChildren();
            if (addressRecords.length === 0) {
                const empty = makeElement('p', 'rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 md:col-span-2 xl:col-span-3', @js(__('shop.addresses.empty')));
                empty.dataset.addressEmpty = '';
                addressList.append(empty);
                return;
            }
            addressRecords.forEach((address) => addressList.append(createAddressCard(address)));
        };
        const setMode = (mode) => {
            modeButtons.forEach((button) => {
                const active = button.dataset.addressMode === mode;
                button.setAttribute('aria-selected', String(active));
                button.classList.toggle('bg-white', active);
                button.classList.toggle('text-slate-900', active);
                button.classList.toggle('shadow-sm', active);
                button.classList.toggle('text-slate-600', !active);
            });
            modePanels.forEach((panel) => {
                const active = panel.dataset.addressModePanel === mode;
                window.clearTimeout(Number(panel.dataset.hideTimer));
                if (active) {
                    panel.hidden = false;
                    window.requestAnimationFrame(() => panel.classList.add('is-active'));
                } else {
                    panel.classList.remove('is-active');
                    panel.dataset.hideTimer = String(window.setTimeout(() => {
                        if (!panel.classList.contains('is-active')) {
                            panel.hidden = true;
                        }
                    }, 300));
                }
            });
            if (mode === 'map') {
                initializeAddressMap();
                const latitude = Number(latitudeInput.value);
                const longitude = Number(longitudeInput.value);
                if (Number.isFinite(latitude) && Number.isFinite(longitude) && latitudeInput.value !== '' && longitudeInput.value !== '') {
                    positionAddressMarker(latitude, longitude, false);
                } else {
                    positionAddressMarker(11.5564, 104.9282);
                }
                window.requestAnimationFrame(() => addressMap?.invalidateSize());
            }
        };
        const openModal = (address = null) => {
            form.reset();
            editingAddressId = address?.id ?? null;
            title.textContent = editingAddressId ? @js(__('shop.addresses.edit_title')) : @js(__('shop.addresses.add'));
            form.elements.namedItem('label').value = address?.label ?? 'Home';
            form.elements.namedItem('recipient_name').value = address?.recipient_name ?? @json(auth()->user()->name ?? '');
            form.elements.namedItem('phone').value = address?.phone ?? @json(auth()->user()->phone ?? '');
            provinceSelect.value = address?.province_city ?? 'Phnom Penh';
            districtInput.value = address?.district_khan ?? '';
            addressLine.value = address?.address_line ?? '';
            latitudeInput.value = address?.latitude ?? '';
            longitudeInput.value = address?.longitude ?? '';
            form.querySelector('input[type="checkbox"][name="is_default"]').checked = Boolean(address?.is_default);
            modal.hidden = false;
            window.requestAnimationFrame(() => dialog.classList.add('is-visible'));
            setMode('manual');
            if (address?.latitude !== null && address?.longitude !== null) {
                positionAddressMarker(Number(address.latitude), Number(address.longitude), false);
            }
        };
        const closeModal = () => {
            dialog.classList.remove('is-visible');
            window.setTimeout(() => {
                if (!dialog.classList.contains('is-visible')) {
                    modal.hidden = true;
                }
            }, 200);
        };
        const nominatim = async (url, signal) => {
            const response = await fetch(url, {
                signal,
                headers: { Accept: 'application/json', 'Accept-Language': @js(app()->getLocale()) },
            });
            if (!response.ok) {
                throw new Error(@js(__('shop.addresses.lookup_unavailable')));
            }

            return response.json();
        };
        const matchingProvince = (value) => {
            const normalized = String(value ?? '').trim().toLowerCase().replace(/^phnom penh municipality$/, 'phnom penh');
            return Array.from(provinceSelect.options).find((option) => option.value.toLowerCase() === normalized)
                ?? Array.from(provinceSelect.options).find((option) => normalized.includes(option.value.toLowerCase()));
        };
        const reverseGeocode = async (latitude, longitude) => {
            const currentRequestId = ++reverseRequestId;
            mapStatus.textContent = @js(__('shop.addresses.finding_address'));
            const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&addressdetails=1&lat=${encodeURIComponent(latitude)}&lon=${encodeURIComponent(longitude)}`;
            try {
                const result = await nominatim(url);
                if (currentRequestId !== reverseRequestId) {
                    return;
                }
                addressLine.value = result.display_name ?? `${latitude}, ${longitude}`;
                const address = result.address ?? {};
                const province = matchingProvince(address.state ?? address.province ?? address.city ?? address.town ?? address.county);
                if (province) {
                    provinceSelect.value = province.value;
                }
                districtInput.value = address.suburb ?? address.city_district ?? address.county ?? '';
                mapStatus.textContent = @js(__('shop.addresses.location_selected'));
            } catch (error) {
                if (currentRequestId === reverseRequestId) {
                    mapStatus.textContent = error.message;
                }
            }
        };
        const positionAddressMarker = (latitude, longitude, reverse = true) => {
            latitudeInput.value = String(latitude);
            longitudeInput.value = String(longitude);
            if (addressMap && window.L) {
                const location = [latitude, longitude];
                addressMap.setView(location, Math.max(addressMap.getZoom(), 15));
                if (!addressMarker) {
                    addressMarker = window.L.marker(location, { draggable: true }).addTo(addressMap);
                    addressMarker.on('dragend', () => {
                        const point = addressMarker.getLatLng();
                        positionAddressMarker(point.lat, point.lng);
                    });
                } else {
                    addressMarker.setLatLng(location);
                }
            }
            if (reverse) {
                reverseGeocode(latitude, longitude);
            }
        };
        function initializeAddressMap() {
            if (addressMap || !window.L) {
                if (!window.L) {
                    mapStatus.textContent = @js(__('shop.addresses.map_unavailable'));
                }
                return;
            }

            addressMap = window.L.map('account-address-map').setView([11.5564, 104.9282], 13);
            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(addressMap);
            addressMap.on('click', (event) => positionAddressMarker(event.latlng.lat, event.latlng.lng));
            window.requestAnimationFrame(() => addressMap.invalidateSize());
        }

        document.querySelector('[data-add-address]').addEventListener('click', () => openModal());
        document.querySelectorAll('[data-close-address]').forEach((button) => button.addEventListener('click', closeModal));
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });
        modeButtons.forEach((button) => button.addEventListener('click', () => setMode(button.dataset.addressMode)));

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const payload = Object.fromEntries(new FormData(form).entries());
            payload.is_default = form.querySelector('input[type="checkbox"][name="is_default"]').checked;
            const method = editingAddressId ? 'PUT' : 'POST';
            const url = editingAddressId
                ? form.dataset.updateUrl.replace('__ADDRESS__', encodeURIComponent(editingAddressId))
                : form.dataset.storeUrl;
            const saveButton = form.querySelector('[data-address-save]');
            saveButton.disabled = true;
            try {
                const result = await window.AppAjax.request(url, {
                    method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });
                addressRecords = result.addresses;
                renderAddresses();
                closeModal();
                showToast(result.message);
            } catch (error) {
                showToast(error.message, 'error');
            } finally {
                saveButton.disabled = false;
            }
        });

        addressList.addEventListener('click', async (event) => {
            const button = event.target.closest('[data-address-action]');
            if (!button) {
                return;
            }
            const addressId = button.dataset.addressId;
            const address = addressRecords.find((record) => String(record.id) === addressId);
            if (button.dataset.addressAction === 'edit' && address) {
                openModal(address);
                return;
            }
            if (button.dataset.addressAction === 'delete' && !window.confirm(@js(__('shop.addresses.delete_confirm')))) {
                return;
            }
            const url = button.dataset.addressAction === 'default'
                ? addressList.dataset.defaultUrl.replace('__ADDRESS__', encodeURIComponent(addressId))
                : addressList.dataset.deleteUrl.replace('__ADDRESS__', encodeURIComponent(addressId));
            const method = button.dataset.addressAction === 'default' ? 'PATCH' : 'DELETE';
            button.disabled = true;
            try {
                const result = await window.AppAjax.request(url, { method });
                addressRecords = result.addresses;
                renderAddresses();
                showToast(result.message);
            } catch (error) {
                button.disabled = false;
                showToast(error.message, 'error');
            }
        });

        searchInput.addEventListener('input', () => {
            window.clearTimeout(searchTimer);
            searchController?.abort();
            const query = searchInput.value.trim();
            searchResults.replaceChildren();
            if (query.length < 3) {
                return;
            }
            searchTimer = window.setTimeout(async () => {
                searchController = new AbortController();
                try {
                    const results = await nominatim(`https://nominatim.openstreetmap.org/search?format=jsonv2&addressdetails=1&limit=5&countrycodes=kh&q=${encodeURIComponent(query)}`, searchController.signal);
                    searchResults.replaceChildren();
                    results.forEach((result) => {
                        const option = makeElement('button', 'rounded-lg px-3 py-2 text-left text-xs text-slate-700 hover:bg-slate-100', result.display_name);
                        option.type = 'button';
                        option.addEventListener('click', () => {
                            const latitude = Number(result.lat);
                            const longitude = Number(result.lon);
                            positionAddressMarker(latitude, longitude, false);
                            addressLine.value = result.display_name;
                            const address = result.address ?? {};
                            const province = matchingProvince(address.state ?? address.province ?? address.city ?? address.town ?? address.county);
                            if (province) {
                                provinceSelect.value = province.value;
                            }
                            mapStatus.textContent = @js(__('shop.addresses.location_selected'));
                            searchResults.replaceChildren();
                        });
                        searchResults.append(option);
                    });
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        mapStatus.textContent = error.message;
                    }
                }
            }, 1000);
        });

        document.querySelector('[data-address-gps]').addEventListener('click', () => {
            if (!navigator.geolocation) {
                mapStatus.textContent = @js(__('shop.addresses.location_services_unavailable'));
                return;
            }
            mapStatus.textContent = @js(__('shop.addresses.finding_location'));
            navigator.geolocation.getCurrentPosition(
                (position) => positionAddressMarker(position.coords.latitude, position.coords.longitude),
                (error) => {
                    mapStatus.textContent = error.code === error.PERMISSION_DENIED
                        ? @js(__('shop.addresses.location_permission_denied'))
                        : @js(__('shop.addresses.location_failed'));
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 },
            );
        });
    });
</script>
@endsection
