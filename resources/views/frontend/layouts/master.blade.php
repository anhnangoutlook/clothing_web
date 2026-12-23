@php
$storeName = $storeSettings->get('store_name', 'Fashion');
$storeLogo = $storeSettings->get('logo_url');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="active-currency" content="{{ session('currency', 'USD') }}">
    <meta name="currency-exchange-rate" content="{{ $storeSettings->get('currency_exchange_rate', '4100') }}">
    @stack('head')
    @php
    $storeFavicon = $storeSettings->get('favicon_url');
    @endphp
    <link rel="icon" href="{{ $storeFavicon ? (str_starts_with($storeFavicon, 'http') ? $storeFavicon : asset('storage/'.$storeFavicon)) : asset('favicon.ico') }}">
    <title>@yield('title', $storeName.' — '.__('app.layout.storefront_title'))</title>
    <script>
        window.uiMessages = @js([
            'requestFailed' => __('app.client.request_failed'),
            'unexpectedResponse' => __('app.client.unexpected_response'),
            'deleteItemConfirm' => __('app.client.delete_item_confirm'),
            'changesSaved' => __('app.client.changes_saved'),
            'cartLabel' => __('shop.cart.title'),
            'cartAria' => __('shop.cart.cart_aria', ['count' => ':count']),
            'coupon' => __('shop.cart.coupon'),
            'couponApplied' => __('shop.cart.coupon_applied'),
            'couponRemoved' => __('shop.cart.coupon_removed'),
            'enterCoupon' => __('shop.cart.enter_coupon'),
            'statusPreparing' => __('shop.orders.status_preparing'),
            'statusPending' => __('shop.orders.status_pending'),
            'statusShipped' => __('shop.orders.status_shipped'),
            'statusCompleted' => __('shop.orders.status_completed'),
            'statusCancelled' => __('shop.orders.status_cancelled'),
            'statusApproved' => __('shop.refunds.return_status.approved'),
            'statusRejected' => __('shop.refunds.rejected'),
            'statusRefunded' => __('shop.orders.status_refunded'),
            'paymentPaid' => __('shop.orders.payment_paid'),
            'paymentPending' => __('shop.orders.payment_pending'),
            'paymentFailed' => __('shop.orders.payment_failed'),
            'ratingOutOf' => __('shop.product.reviews_out_of', ['rating' => ':rating']),
            'productsUpdated' => __('shop.catalog.updated'),
            'noMatchingProducts' => __('shop.catalog.no_matching_products'),
            'searching' => __('shop.catalog.searching'),
            'collection' => __('shop.product.collection'),
            'addWishlist' => __('shop.product.add_wishlist'),
            'removeWishlist' => __('shop.product.remove_wishlist'),
            'couponCreated' => __('admin.coupons.created'),
            'viewCoupons' => __('admin.coupons.view_coupons'),
            'couponSaved' => __('admin.coupons.saved'),
            'couponStatusUpdated' => __('admin.coupons.status_updated'),
            'couponActive' => __('admin.common.active'),
            'couponInactive' => __('admin.coupons.inactive'),
            'couponActivate' => __('admin.coupons.activate'),
            'couponDeactivate' => __('admin.coupons.deactivate'),
            'markRefunded' => __('shop.orders.status_refunded'),
            'approve' => __('admin.common.approve'),
            'unapprove' => __('admin.common.unapprove'),
        ]);
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if (app()->getLocale() === 'km')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @endif
    <style>
        .frontend-primary-nav,
        .frontend-header-account-label {
            display: none;
        }
        .frontend-header-logo img {
            max-width: 76px;
        }
        .frontend-header-actions {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }
        .frontend-account-dropdown {
            position: relative;
            display: flex;
            align-items: center;
        }
        .frontend-account-trigger {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 0;
            padding: 0;
            border: 0;
            background: transparent;
            color: #111827;
            cursor: pointer;
            font: inherit;
        }
        .frontend-account-avatar {
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            border: 1px solid #e5e7eb;
            border-radius: 9999px;
            object-fit: cover;
        }
        .frontend-account-initial {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffedd5;
            color: #ea580c;
            font-size: 12px;
            font-weight: 700;
        }
        .frontend-account-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            z-index: 60;
            width: 196px;
            padding: 6px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
        }
        .frontend-account-menu[x-cloak] {
            display: none !important;
        }
        .frontend-account-menu a,
        .frontend-account-menu button {
            display: flex;
            width: 100%;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #374151;
            cursor: pointer;
            font: inherit;
            font-size: 14px;
            text-align: left;
            text-decoration: none;
        }
        .frontend-account-menu-icon {
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
        }
        .frontend-account-menu a:hover,
        .frontend-account-menu button:hover {
            background: #fff7ed;
            color: #c2410c;
        }
        .frontend-account-menu form {
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid #f3f4f6;
        }
        .frontend-account-menu form[data-ajax-currency] {
            display: grid;
            gap: 6px;
            margin: 4px 0;
            padding: 10px 12px;
        }
        .frontend-account-menu form[data-ajax-currency] label {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #6b7280;
            font-size: 12px;
        }
        .frontend-account-menu form[data-ajax-currency] select {
            width: 100%;
            box-sizing: border-box;
            padding: 7px 8px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            background: #ffffff;
            color: #374151;
            font: inherit;
            font-size: 13px;
        }
        .frontend-header-actions [data-cart-link] {
            position: relative;
            left: -10px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
        }
        .frontend-header-actions [data-cart-count] {
            position: absolute;
            top: -6px;
            right: -8px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 9999px;
            background: #ea580c;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            line-height: 18px;
            text-align: center;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }
        .frontend-header-actions [data-cart-count].hidden {
            display: none !important;
        }
        @keyframes cartBounce {
            0%, 100% {
                transform: scale(1);
            }
            45% {
                transform: scale(1.3);
            }
            70% {
                transform: scale(0.9);
            }
        }
        .cart-bounce {
            animation: cartBounce 0.45s ease-out;
        }
        @keyframes frontendSkeletonShimmer {
            to {
                transform: translateX(100%);
            }
        }
        @keyframes heartPop {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.3);
            }
        }
        @keyframes productImageCrossfade {
            from {
                opacity: 0.2;
            }
            to {
                opacity: 1;
            }
        }
        .frontend-skeleton-block {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            background: #e9edf2;
        }
        .frontend-skeleton-card {
            display: grid;
            align-content: start;
            gap: 12px;
        }
        .frontend-skeleton-block::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgb(255 255 255 / 65%), transparent);
            content: "";
            transform: translateX(-100%);
            animation: frontendSkeletonShimmer 1.2s ease-in-out infinite;
        }
        .frontend-skeleton-image {
            aspect-ratio: 1;
            width: 100%;
        }
        #home-products-grid .frontend-skeleton-image {
            aspect-ratio: 3 / 4;
        }
        .frontend-skeleton-line {
            width: 72%;
            height: 12px;
        }
        .frontend-skeleton-line-short {
            width: 44%;
            height: 10px;
        }
        .frontend-product-card {
            opacity: 1;
            visibility: visible;
            border-radius: 8px;
            text-shadow: none;
        }
        .frontend-product-card-image {
            overflow: hidden;
        }
        .frontend-product-card-image img {
            transition: transform 0.35s ease;
        }
        .frontend-product-card:hover .frontend-product-card-image img {
            transform: scale(1.05);
        }
        .frontend-product-card [data-ajax-cart] button {
            transition: transform 0.25s ease;
        }
        .frontend-product-card:hover [data-ajax-cart] button {
            transform: scale(1.06);
        }
        .frontend-filter-fade-in {
            opacity: 1;
            visibility: visible;
            transform: translateY(8px);
            transition: transform 0.22s ease;
        }
        .frontend-filter-fade-in.is-visible {
            transform: translateY(0);
        }
        .wishlist-heart-pop {
            animation: heartPop 0.3s ease-out;
        }
        .product-image-crossfade {
            animation: productImageCrossfade 0.2s ease;
        }
        .live-search-results {
            width: min(340px, calc(100vw - 32px));
            max-height: min(60vh, 360px);
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 16px 36px rgb(15 23 42 / 16%);
        }
        .live-search-result {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            color: #0f172a;
            text-decoration: none;
        }
        .live-search-result:hover,
        .live-search-result:focus-visible {
            background: #f8fafc;
        }
        .live-search-result img {
            width: 44px;
            height: 52px;
            flex: 0 0 44px;
            border-radius: 8px;
            background: #f1f5f9;
            object-fit: cover;
        }
        .size-guide-modal {
            position: fixed;
            inset: 0;
            z-index: 120;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgb(15 23 42 / 55%);
            opacity: 0;
            transition: opacity 0.18s ease;
        }
        .size-guide-modal[hidden] {
            display: none;
        }
        .size-guide-modal.is-open {
            opacity: 1;
        }
        .size-guide-dialog {
            width: min(680px, 100%);
            max-height: min(85vh, 680px);
            overflow: auto;
            border-radius: 20px;
            background: #ffffff;
            padding: 22px;
            opacity: 0;
            transform: translateY(8px);
            transition: opacity 0.18s ease, transform 0.18s ease;
        }
        .size-guide-modal.is-open .size-guide-dialog {
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            .frontend-skeleton-block::after,
            .cart-bounce,
            .wishlist-heart-pop,
            .product-image-crossfade {
                animation: none !important;
            }
            .frontend-product-card,
            .frontend-product-card-image img,
            .frontend-product-card [data-ajax-cart] button,
            .frontend-filter-fade-in,
            .live-search-results,
            .size-guide-modal,
            .size-guide-dialog {
                transition: none !important;
            }
            .category-menu-panel {
                transition: none !important;
            }
            .frontend-filter-fade-in {
                transform: none;
            }
            .frontend-product-card:hover,
            .frontend-product-card:hover .frontend-product-card-image img,
            .frontend-product-card:hover [data-ajax-cart] button {
                transform: none;
            }
        }
        @media (max-width: 360px) {
            .frontend-header-logo img {
                max-width: 56px;
            }
            .frontend-header-logo {
                left: 42%;
            }
            .frontend-header-actions {
                gap: 18px;
            }
            .frontend-header-actions > a:last-child {
                width: 32px;
                height: 32px;
            }
        }
        @media (min-width: 361px) and (max-width: 600px) {
            .frontend-header-logo {
                left: 42%;
            }
        }
        @media (min-width: 1201px) {
            .frontend-primary-nav {
                display: flex;
            }
            .frontend-header-account-label {
                display: inline;
            }
            .frontend-header-logo img {
                max-width: none;
            }
            .frontend-header-actions {
                gap: 12px;
            }
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased" @if (app()->getLocale() === 'km') style="font-family: 'Kantumruy Pro', 'Noto Sans Khmer', sans-serif;" @endif>
@php
    $viewOnlyMode = auth()->check() && auth()->user()->isStorefrontViewOnly();
    $viewOnlyRole = $viewOnlyMode ? auth()->user()->storefrontViewOnlyRole() : null;
@endphp
@include('partials.toast-stack')
<div x-data="{ menuOpen: false }" class="min-h-screen">
    <header class="sticky top-0 z-[50] border-b border-[#e5e7eb] bg-white" style="position: sticky; top: 0; z-index: 50; height: 68px; box-sizing: border-box; background: #ffffff; border-bottom: 1px solid #e5e7eb;">
        <div class="relative mx-auto flex h-full max-w-[1440px] items-center justify-between px-5 lg:pl-10 lg:pr-6" style="position: relative; display: flex; height: 100%; align-items: center; justify-content: space-between;">
            <div class="flex items-center gap-8">
                <button type="button" class="rounded-full p-2 hover:bg-slate-100" aria-label="{{ __('app.nav.open_menu') }}" @click="menuOpen = true">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <nav class="frontend-primary-nav hidden items-center gap-7 text-base font-medium text-gray-900 lg:flex">
                    <a href="{{ route('home') }}" class="hover:text-orange-500">{{ __('app.nav.home') }}</a>
                    <a href="{{ route('catalog.index') }}" class="hover:text-orange-500">{{ __('app.nav.shop') }}</a>
                    <a href="{{ route('journal.index') }}" class="hover:text-orange-500">{{ __('app.nav.journal') }}</a>
                    <a href="{{ route('contact.create') }}" class="hover:text-orange-500">{{ __('app.nav.contact') }}</a>
                    <a href="{{ route('about') }}" class="hover:text-orange-500">{{ __('app.nav.about') }}</a>
                </nav>
            </div>
            <a href="{{ route('home') }}" class="frontend-header-logo absolute left-1/2 flex -translate-x-1/2 items-center" aria-label="{{ __('app.nav.home') }}">
                <img src="{{ $storeLogo ? (str_starts_with($storeLogo, 'http') ? $storeLogo : asset('storage/'.$storeLogo)) : asset('img/logo.svg') }}" class="h-8 w-auto max-w-[76px] object-contain sm:max-w-none" alt="{{ $storeName }}">
            </a>
            <div class="frontend-header-actions flex flex-nowrap items-center gap-2 whitespace-nowrap text-base font-medium sm:gap-3">
                @if (! $viewOnlyMode)
                <a href="{{ route('cart.index') }}" aria-label="{{ __('shop.cart.title') }}" data-cart-link>
                    <img id="cart-icon" src="{{ asset('img/cart.svg') }}" class="h-6 w-6" alt="" aria-hidden="true">
                    @php
                    $cartCount = array_sum(array_map('intval', session('cart', [])));
                    @endphp
                    <span data-cart-count class="{{ $cartCount > 0 ? '' : 'hidden' }}">{{ $cartCount }}</span>
                </a>
                @endif
                @auth
                    @include('shared.notification-bell')
                    @php
                    $accountAvatar = auth()->user()->profile_image;
                    $accountInitial = strtoupper(substr(trim((string) auth()->user()->name) ?: 'U', 0, 1));
                    @endphp
                    <div class="frontend-account-dropdown" x-data="{ accountOpen: false }" @click.outside="accountOpen = false">
                        <button type="button" class="frontend-account-trigger" @click="accountOpen = !accountOpen" :aria-expanded="accountOpen" aria-haspopup="true" aria-controls="frontend-account-menu">
                            @if ($accountAvatar)
                                <img src="{{ str_starts_with($accountAvatar, 'http') ? $accountAvatar : route('profile.avatar', ['v' => sha1($accountAvatar)]) }}" class="frontend-account-avatar" data-account-avatar alt="">
                            @else
                                <span class="frontend-account-avatar frontend-account-initial" data-account-avatar aria-hidden="true">{{ $accountInitial }}</span>
                            @endif
                        </button>
                        <div id="frontend-account-menu" class="frontend-account-menu" x-cloak x-show="accountOpen" x-transition>
                            <a href="{{ route('profile.index') }}" @click="accountOpen = false">
                                <svg class="frontend-account-menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <circle cx="12" cy="8" r="3.5"/>
                                    <path stroke-linecap="round" d="M5 21a7 7 0 0 1 14 0"/>
                                </svg>
                                <span>{{ __('app.nav.profile') }}</span>
                            </a>
                            <a href="{{ route('profile.settings') }}" class="gap-3" @click="accountOpen = false">
                                <img src="{{ asset('img/setting.svg') }}" class="frontend-account-menu-icon object-contain" alt="" aria-hidden="true">
                                <span>{{ __('app.nav.settings') }}</span>
                            </a>
                            <nav aria-label="{{ __('app.common.language') }}" style="display:flex;align-items:center;justify-content:center;gap:2px;margin:4px 6px;padding:4px;border-bottom:1px solid #f3f4f6;white-space:nowrap;font-size:12px;line-height:1;">
                                <a href="{{ route('lang.switch', 'en') }}" @click="accountOpen = false" @if (app()->getLocale() === 'en') aria-current="true" @endif style="display:inline-flex;width:auto;align-items:center;padding:6px 8px;border-radius:9999px;text-decoration:none;{{ app()->getLocale() === 'en' ? 'background:#fff7ed;color:#c2410c;font-weight:700;' : 'color:#64748b;font-weight:500;' }}">EN</a>
                                <span aria-hidden="true" style="color:#cbd5e1">|</span>
                                <a href="{{ route('lang.switch', 'km') }}" @click="accountOpen = false" @if (app()->getLocale() === 'km') aria-current="true" @endif style="display:inline-flex;width:auto;align-items:center;padding:6px 8px;border-radius:9999px;text-decoration:none;{{ app()->getLocale() === 'km' ? 'background:#fff7ed;color:#c2410c;font-weight:700;' : 'color:#64748b;font-weight:500;' }}">ខ្មែរ</a>
                            </nav>
                            <form method="POST" action="{{ route('currency.update') }}" class="frontend-account-currency" data-ajax-currency>
                                @csrf
                                <label for="store-currency-profile">
                                    <svg class="frontend-account-menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" d="M16 8.5c-.6-.8-1.6-1.2-3-1.2-1.6 0-2.7.8-2.7 2s1.1 1.7 2.7 2.1c1.6.4 2.7 1 2.7 2.1 0 1.2-1.2 2-3 2-1.3 0-2.4-.5-3.1-1.4M12 5.5v13"/>
                                    </svg>
                                    <span>{{ __('app.nav.currency') }}</span>
                                </label>
                                <select id="store-currency-profile" name="currency">
                                    <option value="USD" @selected(session('currency', 'USD') === 'USD')>USD ($)</option>
                                    <option value="KHR" @selected(session('currency') === 'KHR')>KHR (៛)</option>
                                </select>
                            </form>
                            <a href="{{ route('my-orders.index') }}" @click="accountOpen = false">
                                <svg class="frontend-account-menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3.75h12a1.5 1.5 0 0 1 1.5 1.5v15l-7.5-4-7.5 4v-15A1.5 1.5 0 0 1 6 3.75Z"/>
                                    <path stroke-linecap="round" d="M9 8h6M9 11.5h6"/>
                                </svg>
                                <span>{{ __('app.nav.my_orders') }}</span>
                            </a>
                            @if ($viewOnlyMode || in_array(strtolower(trim((string) auth()->user()->role)), ['super_admin', 'admin'], true))
                                @php
                                    $dashboardUrl = in_array(strtolower(trim((string) auth()->user()->role)), ['super_admin', 'admin'], true)
                                        ? route('admin.dashboard')
                                        : (strtolower(trim((string) auth()->user()->role)) === 'cashier' ? route('cashier.index') : route('staff-panel.index'));
                                @endphp
                                <a href="{{ $dashboardUrl }}" @click="accountOpen = false">
                                    <svg class="frontend-account-menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <rect x="4" y="4" width="6" height="6" rx="1"/>
                                        <rect x="14" y="4" width="6" height="6" rx="1"/>
                                        <rect x="4" y="14" width="6" height="6" rx="1"/>
                                        <rect x="14" y="14" width="6" height="6" rx="1"/>
                                    </svg>
                                    <span>Back to Dashboard</span>
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">
                                    <svg class="frontend-account-menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5M15 12H3"/>
                                        <path stroke-linecap="round" d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                                    </svg>
                                    <span>{{ __('app.nav.logout') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="frontend-account-dropdown" x-data="{ accountOpen: false }" @click.outside="accountOpen = false">
                        <button type="button" class="frontend-account-trigger" style="gap:6px;" @click="accountOpen = !accountOpen" :aria-expanded="accountOpen" aria-haspopup="true" aria-controls="frontend-guest-account-menu" aria-label="{{ __('app.nav.account') }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 20a7 7 0 0 1 14 0"/></svg><span class="frontend-header-account-label hidden lg:inline">{{ __('app.nav.account') }}</span>
                        </button>
                        <div id="frontend-guest-account-menu" class="frontend-account-menu" x-cloak x-show="accountOpen" x-transition>
                              <a href="{{ route('login') }}" @click="accountOpen = false">
                                <svg class="frontend-account-menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <circle cx="12" cy="8" r="3.5"/>
                                    <path stroke-linecap="round" d="M5 20a7 7 0 0 1 14 0"/>
                                </svg>
                                <span>{{ __('app.nav.account') }}</span>
                            </a>
                            <nav aria-label="{{ __('app.common.language') }}" style="display:flex;align-items:center;justify-content:center;gap:2px;margin:4px 6px;padding:4px;white-space:nowrap;font-size:12px;line-height:1;">
                                <a href="{{ route('lang.switch', 'en') }}" @click="accountOpen = false" @if (app()->getLocale() === 'en') aria-current="true" @endif style="display:inline-flex;width:auto;align-items:center;padding:6px 8px;border-radius:9999px;text-decoration:none;{{ app()->getLocale() === 'en' ? 'background:#fff7ed;color:#c2410c;font-weight:700;' : 'color:#64748b;font-weight:500;' }}">EN</a>
                                <span aria-hidden="true" style="color:#cbd5e1">|</span>
                                <a href="{{ route('lang.switch', 'km') }}" @click="accountOpen = false" @if (app()->getLocale() === 'km') aria-current="true" @endif style="display:inline-flex;width:auto;align-items:center;padding:6px 8px;border-radius:9999px;text-decoration:none;{{ app()->getLocale() === 'km' ? 'background:#fff7ed;color:#c2410c;font-weight:700;' : 'color:#64748b;font-weight:500;' }}">ខ្មែរ</a>
                            </nav>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>
    <div x-cloak x-show="menuOpen" class="fixed inset-0 z-50">
        <button class="absolute inset-0 bg-slate-950/40" aria-label="{{ __('app.nav.close_menu') }}" @click="menuOpen = false"></button>
        <aside x-transition class="relative flex h-full w-80 max-w-[85vw] flex-col bg-white shadow-2xl">
            <div class="relative flex h-20 shrink-0 items-center justify-end border-b border-slate-200 px-6">
                <a href="{{ route('home') }}" class="absolute left-1/2 flex -translate-x-1/2 items-center" @click="menuOpen = false">
                    <img src="{{ $storeLogo ? (str_starts_with($storeLogo, 'http') ? $storeLogo : asset('storage/'.$storeLogo)) : asset('img/logo.svg') }}" class="h-8 w-auto object-contain" alt="{{ $storeName }}">
                </a>
                <button type="button" class="rounded-full p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900" aria-label="{{ __('app.nav.close_menu') }}" @click="menuOpen = false">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
            <nav class="flex flex-1 flex-col gap-1 overflow-y-auto px-5 py-6 text-lg font-medium">
                <a class="flex items-center gap-3 rounded-xl px-4 py-3 {{ request()->routeIs('home') ? 'bg-orange-50' : 'hover:bg-orange-50' }}" href="{{ route('home') }}" @click="menuOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/></svg>
                    <span>{{ __('app.nav.home') }}</span>
                </a>
                <a class="flex items-center gap-3 rounded-xl px-4 py-3 {{ request()->routeIs('catalog.index') ? 'bg-orange-50' : 'hover:bg-orange-50' }}" href="{{ route('catalog.index') }}" @click="menuOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14l1 13H4L5 8Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 9V6a3 3 0 0 1 6 0v3"/></svg>
                    <span>{{ __('app.nav.shop') }}</span>
                </a>
                <a class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-orange-50" href="{{ route('journal.index') }}" @click="menuOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v14"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 5.5A2.5 2.5 0 0 1 5.5 3H12v18H5.5A2.5 2.5 0 0 0 3 23V5.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 5.5A2.5 2.5 0 0 0 18.5 3H12v18h6.5a2.5 2.5 0 0 1 2.5 2V5.5Z"/></svg>
                    <span>{{ __('app.nav.journal') }}</span>
                </a>
                <a class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-orange-50" href="{{ route('contact.create') }}" @click="menuOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6"/></svg>
                    <span>{{ __('app.nav.contact') }}</span>
                </a>
                <a class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-orange-50" href="{{ route('about') }}" @click="menuOpen = false">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5"/><path stroke-linecap="round" d="M12 8h.01"/></svg>
                    <span>{{ __('app.nav.about') }}</span>
                </a>
                <a class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-orange-50" href="{{ route('creators.index') }}" @click="menuOpen = false">
                    <span>{{ __('app.nav.creators') }}</span>
                </a>
                <a class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-orange-50" href="{{ route('local-offers.index') }}" @click="menuOpen = false">
                    <span>{{ __('app.nav.local_offers') }}</span>
                </a>
                <a class="flex items-center gap-3 rounded-xl px-4 py-3 hover:bg-orange-50" href="{{ route('privacy.preferences') }}" @click="menuOpen = false">
                    <span>{{ __('app.nav.privacy_preferences') }}</span>
                </a>
                @auth
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3 {{ request()->routeIs('my-orders.*') ? 'bg-orange-50' : 'hover:bg-orange-50' }}" href="{{ route('my-orders.index') }}" @click="menuOpen = false">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"/></svg>
                        <span>{{ __('app.nav.my_orders') }}</span>
                    </a>
                @endauth
                @guest
                    <form method="POST" action="{{ route('currency.update') }}" class="mt-2 px-4" data-ajax-currency>
                        @csrf
                        <label for="store-currency-mobile" class="mb-2 block text-sm text-slate-500">{{ __('app.nav.currency') }}</label>
                        <select id="store-currency-mobile" name="currency" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                            <option value="USD" @selected(session('currency', 'USD') === 'USD')>USD ($)</option>
                            <option value="KHR" @selected(session('currency') === 'KHR')>KHR (៛)</option>
                        </select>
                    </form>
                @endguest
            </nav>
            <div class="shrink-0 border-t border-slate-100 px-6 py-5">
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="flex justify-center">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center gap-2.5 rounded-xl px-5 py-3 text-lg font-medium text-rose-600 transition hover:bg-rose-50">
                            <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/>
                                <path d="M10 17l-5-5 5-5"/>
                                <path d="M5 12h11"/>
                            </svg>
                            <span>{{ __('app.nav.logout') }}</span>
                        </button>
                    </form>
                @else
                    <div class="flex justify-center">
                        <a class="inline-flex items-center justify-center gap-2.5 rounded-xl px-5 py-3 text-lg font-medium text-orange-600 transition hover:bg-orange-50" href="{{ route('login') }}" @click="menuOpen = false">
                            <svg class="h-6 w-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/>
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H4"/>
                            </svg>
                            <span>{{ __('app.nav.login') }}</span>
                        </a>
                    </div>
                @endauth
            </div>
        </aside>
    </div>
    @unless (app(\App\Services\ConsentService::class)->hasDecision(request(), 'analytics', 'web'))
        <aside class="fixed inset-x-4 bottom-4 z-40 mx-auto max-w-3xl rounded-2xl border border-slate-200 bg-white p-5 shadow-xl sm:flex sm:items-center sm:justify-between sm:gap-6">
            <div>
                <p class="font-semibold text-slate-900">{{ __('app.privacy.title') }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $storeSettings->get('privacy_consent_policy') ?: __('app.privacy.description') }}</p>
            </div>
            <div class="mt-4 flex shrink-0 gap-2 sm:mt-0">
                <a href="{{ route('privacy.preferences') }}" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">{{ __('app.nav.privacy_preferences') }}</a>
                <form method="POST" action="{{ route('consent.analytics') }}">@csrf<input type="hidden" name="consent" value="rejected"><button class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">{{ __('app.privacy.reject') }}</button></form>
                <form method="POST" action="{{ route('consent.analytics') }}">@csrf<input type="hidden" name="consent" value="accepted"><button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ __('app.privacy.accept') }}</button></form>
            </div>
        </aside>
    @endunless
    <main>@yield('content')</main>
    @if (request()->routeIs('home'))
        <footer id="footer" class="mt-20 bg-[#2B3445] text-slate-300">
            <div class="mx-auto grid max-w-[1440px] gap-10 px-6 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:px-10">
                <div><h3 class="mb-4 text-lg font-semibold text-white">{{ $storeName }}</h3><p class="max-w-sm text-sm leading-6">{{ $storeSettings->get('footer_text', __('app.footer.tagline')) }}</p></div>
                <div><h3 class="mb-4 text-sm font-bold tracking-widest text-orange-300">{{ __('app.footer.explore') }}</h3><div class="grid gap-3 text-sm"><a href="{{ route('catalog.index') }}">{{ __('app.footer.shop_all') }}</a><a href="{{ route('journal.index') }}">{{ __('app.nav.journal') }}</a><a href="{{ route('about') }}">{{ __('app.footer.about_us') }}</a><a href="{{ route('privacy.preferences') }}">{{ __('app.nav.privacy_preferences') }}</a></div></div>
                <div><h3 class="mb-4 text-sm font-bold tracking-widest text-orange-300">{{ __('app.footer.customer_care') }}</h3><div class="grid gap-3 text-sm"><a href="{{ route('contact.create') }}">{{ __('app.footer.contact_us') }}</a>@auth<a href="{{ route('account.orders') }}">{{ __('app.footer.track_order') }}</a>@endauth</div></div>
                <div><h3 class="mb-4 text-sm font-bold tracking-widest text-orange-300">{{ __('app.footer.contact') }}</h3><div class="grid gap-2 text-sm">@if ($storeSettings->get('contact_email'))<a href="mailto:{{ $storeSettings->get('contact_email') }}">{{ $storeSettings->get('contact_email') }}</a>@endif @if ($storeSettings->get('contact_phone'))<a href="tel:{{ $storeSettings->get('contact_phone') }}">{{ $storeSettings->get('contact_phone') }}</a>@endif @if ($storeSettings->get('contact_address'))<p>{{ $storeSettings->get('contact_address') }}</p>@endif</div></div>
            </div>
            <div class="border-t border-white/10 py-5 text-center text-xs text-slate-400">© {{ date('Y') }} {{ $storeName }}. {{ __('app.footer.rights') }}</div>
        </footer>
    @endif
</div>
<script>
    function flyToCart(sourceImgEl) {
        const cartIcon = document.querySelector('#cart-icon, [data-cart-link] img');
        if (!sourceImgEl || !cartIcon) {
            return;
        }

        const sourceRect = sourceImgEl.getBoundingClientRect();
        const cartRect = cartIcon.getBoundingClientRect();
        const flyImage = sourceImgEl.cloneNode();

        Object.assign(flyImage.style, {
            position: 'fixed',
            top: `${sourceRect.top}px`,
            left: `${sourceRect.left}px`,
            width: `${sourceRect.width}px`,
            height: `${sourceRect.height}px`,
            zIndex: '9999',
            pointerEvents: 'none',
            objectFit: 'cover',
            borderRadius: '12px',
            boxShadow: '0 10px 25px rgba(0,0,0,0.18)',
        });
        document.body.append(flyImage);

        let fallbackTimer;
        const finishAnimation = () => {
            if (!flyImage.isConnected) {
                return;
            }

            window.clearTimeout(fallbackTimer);
            flyImage.remove();
            [cartIcon, document.querySelector('[data-cart-count]')].filter(Boolean).forEach((element) => {
                element.classList.remove('cart-bounce');
                void element.offsetWidth;
                element.classList.add('cart-bounce');
                element.addEventListener('animationend', () => element.classList.remove('cart-bounce'), { once: true });
            });
        };

        flyImage.addEventListener('transitionend', finishAnimation, { once: true });
        fallbackTimer = window.setTimeout(finishAnimation, 700);

        window.requestAnimationFrame(() => {
            Object.assign(flyImage.style, {
                transition: 'all 0.65s cubic-bezier(0.22, 1, 0.36, 1)',
                top: `${cartRect.top + cartRect.height / 2 - 12}px`,
                left: `${cartRect.left + cartRect.width / 2 - 12}px`,
                width: '24px',
                height: '24px',
                borderRadius: '50%',
                opacity: '0.25',
            });
        });
    }

    window.flyToCart = flyToCart;

    document.addEventListener('click', async (event) => {
        const button = event.target instanceof Element
            ? event.target.closest('[data-follow-toggle]')
            : null;
        if (!button || button.disabled) {
            return;
        }

        button.disabled = true;
        try {
            const result = await window.AppAjax.request(button.dataset.followUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    followable_type: button.dataset.followableType,
                    followable_id: button.dataset.followableId,
                }),
            });
            button.setAttribute('aria-pressed', String(result.followed));
            button.textContent = button.dataset.followMode === 'unfollow'
                ? 'Unfollow'
                : result.followed ? 'Following' : 'Follow';
            window.AppAjax.showToast(result.message);

            const followCard = button.closest('[data-follow-card]');
            if (!result.followed && followCard) {
                followCard.style.opacity = '0';
                followCard.style.transform = 'translateY(8px)';
                window.setTimeout(() => {
                    const followList = followCard.parentElement;
                    followCard.remove();
                    if (followList?.matches('[data-follow-list]') && !followList.querySelector('[data-follow-card]')) {
                        const emptyState = document.createElement('p');
                        emptyState.className = 'rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500';
                        emptyState.textContent = 'You are not following any collections yet.';
                        followList.append(emptyState);
                    }
                }, 220);
            }
        } catch (error) {
            window.AppAjax?.showToast(error.message, 'error');
        } finally {
            if (button.isConnected) {
                button.disabled = false;
            }
        }
    });
</script>
@stack('scripts')
</body>
</html>
