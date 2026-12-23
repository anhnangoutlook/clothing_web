<?php

use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Backend\ActivityLogController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\CashierPosController;
use App\Http\Controllers\Backend\CategoryController as BackendCategoryController;
use App\Http\Controllers\Backend\ContactMessageController;
use App\Http\Controllers\Backend\CouponController as BackendCouponController;
use App\Http\Controllers\Backend\CreatorCampaignAdminController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\DeliveryController;
use App\Http\Controllers\Backend\DeliveryExceptionController;
use App\Http\Controllers\Backend\GrowthDashboardController;
use App\Http\Controllers\Backend\JournalController as BackendJournalController;
use App\Http\Controllers\Backend\LocalOfferAdminController;
use App\Http\Controllers\Backend\OrderController as BackendOrderController;
use App\Http\Controllers\Backend\OrderReturnController;
use App\Http\Controllers\Backend\ProductController as BackendProductController;
use App\Http\Controllers\Backend\RefundRequestController as BackendRefundRequestController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\ReturnRequestController;
use App\Http\Controllers\Backend\ReviewController as BackendReviewController;
use App\Http\Controllers\Backend\StaffController;
use App\Http\Controllers\Backend\StaffPanelController;
use App\Http\Controllers\Backend\StoreSettingController;
use App\Http\Controllers\Backend\UserController as BackendUserController;
use App\Http\Controllers\Frontend\AddressController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CatalogController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ContentController;
use App\Http\Controllers\Frontend\CookieConsentController;
use App\Http\Controllers\Frontend\CreatorPortalController;
use App\Http\Controllers\Frontend\CurrencyPreferenceController;
use App\Http\Controllers\Frontend\FollowingController;
use App\Http\Controllers\Frontend\HistoryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\LocalOfferController;
use App\Http\Controllers\Frontend\OrderTrackingController;
use App\Http\Controllers\Frontend\PrivacyPreferencesController;
use App\Http\Controllers\Frontend\ProductReviewController;
use App\Http\Controllers\Frontend\ProfileController;
use App\Http\Controllers\Frontend\ReferralController;
use App\Http\Controllers\Frontend\WalletController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\RecordGrowthRequestMetrics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', function (string $locale): RedirectResponse {
    abort_unless(in_array($locale, ['en', 'km'], true), 404);

    session(['locale' => $locale]);

    return redirect()->back();
})->name('lang.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/product/{product}', [CatalogController::class, 'show'])->name('products.show');
Route::get('/products/{product}', [CatalogController::class, 'show'])->name('products.show.legacy');
Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])
    ->middleware(['auth', 'storefront.view-only'])
    ->name('wishlist.toggle');
Route::post('/product/{product}/reviews', [ProductReviewController::class, 'store'])->middleware(['auth', 'storefront.view-only'])->name('reviews.store');
Route::post('/currency', [CurrencyPreferenceController::class, 'update'])->name('currency.update');
Route::post('/consent/analytics', [CookieConsentController::class, 'store'])->name('consent.analytics');
Route::get('/privacy/preferences', [PrivacyPreferencesController::class, 'edit'])->name('privacy.preferences');
Route::put('/privacy/preferences', [PrivacyPreferencesController::class, 'update'])->middleware(['storefront.view-only', 'throttle:auth'])->name('privacy.preferences.update');
Route::post('/privacy/preferences/merge-device', [PrivacyPreferencesController::class, 'mergeDevice'])->middleware(['auth', 'storefront.view-only', 'throttle:auth'])->name('privacy.preferences.merge-device');
Route::get('/about', [ContentController::class, 'about'])->name('about');
Route::get('/journal', [ContentController::class, 'journal'])->name('journal.index');
Route::get('/journal/{journal:slug}', [ContentController::class, 'showJournal'])->name('journal.show');
Route::get('/contact', [ContentController::class, 'contact'])->name('contact.create');
Route::post('/contact', [ContentController::class, 'storeContact'])->middleware('throttle:auth')->name('contact.store');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->middleware('storefront.view-only')->name('cart.add');
Route::patch('/cart', [CartController::class, 'update'])->middleware('storefront.view-only')->name('cart.update');
Route::delete('/cart/clear', [CartController::class, 'clear'])->middleware('storefront.view-only')->name('cart.clear');
Route::delete('/cart', [CartController::class, 'remove'])->middleware('storefront.view-only')->name('cart.remove');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->middleware('storefront.view-only')->name('cart.coupon.apply');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->middleware('storefront.view-only')->name('cart.coupon.remove');

Route::middleware(RecordGrowthRequestMetrics::class)->group(function (): void {
    Route::get('/creators', [CreatorPortalController::class, 'directory'])->name('creators.index');
    Route::get('/r/{referralCode:code}', [ReferralController::class, 'visit'])->middleware('throttle:growth-referral')->name('referral.visit');
    Route::get('/offers/local', [LocalOfferController::class, 'index'])->name('local-offers.index');
    Route::post('/offers/local/check', [LocalOfferController::class, 'check'])->middleware('throttle:30,1')->name('local-offers.check');
    Route::post('/offers/local/{localOffer}/redeem', [LocalOfferController::class, 'redeem'])->middleware(['storefront.view-only', 'throttle:growth-redemption'])->name('local-offers.redeem');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:auth')->name('login.store');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->middleware('throttle:auth')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::middleware(RecordGrowthRequestMetrics::class)->group(function (): void {
        Route::get('/creator/application', [CreatorPortalController::class, 'application'])->name('creator.application');
        Route::post('/creator/application', [CreatorPortalController::class, 'storeApplication'])->middleware(['storefront.view-only', 'throttle:growth-referral'])->name('creator.application.store');
        Route::get('/creator/campaigns', [CreatorPortalController::class, 'campaigns'])->name('creator.campaigns');
        Route::post('/creator/campaigns/{creatorCampaign}/accept', [CreatorPortalController::class, 'acceptCampaign'])->middleware('storefront.view-only')->name('creator.campaigns.accept');
        Route::post('/creators/{creatorProfile}/follow', [CreatorPortalController::class, 'toggleFollow'])->middleware(['storefront.view-only', 'throttle:growth-referral'])->name('creators.follow');
    });
    Route::get('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/verify-otp', [AuthController::class, 'submitOtp'])->middleware('throttle:auth')->name('otp.verify.submit');
    Route::post('/verify-otp/resend', [AuthController::class, 'resendOtp'])->middleware('throttle:auth')->name('otp.verify.resend');
    Route::get('/notifications/unread', [NotificationController::class, 'unread'])->name('notifications.unread');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->middleware('storefront.view-only')->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->middleware('storefront.view-only')->name('notifications.read-all');
    Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->middleware('storefront.view-only')->name('checkout.payment');
    Route::post('/checkout/khqr/generate', [CheckoutController::class, 'generateKhqr'])->middleware(['storefront.view-only', 'throttle:bakong-generate'])->name('checkout.khqr.generate');
    Route::post('/checkout/khqr/check', [CheckoutController::class, 'checkKhqr'])->middleware(['storefront.view-only', 'throttle:bakong-check'])->name('checkout.khqr.check');
    Route::post('/checkout/payment', [CheckoutController::class, 'placeOrder'])->middleware(['storefront.view-only', 'throttle:checkout'])->name('checkout.place');
    Route::get('/checkout/order-success/{order}', [CheckoutController::class, 'orderSuccess'])->name('checkout.order-success');
    Route::get('/checkout/payment-success/{order}', [CheckoutController::class, 'paymentSuccess'])->name('checkout.payment-success');
    Route::get('/checkout/payment-return/{order}', [CheckoutController::class, 'paymentReturn'])->name('checkout.payment-return');
    Route::get('/checkout/orders/{order}/status', [CheckoutController::class, 'status'])->name('checkout.status');
    Route::post('/account/orders/{order}/payment', [CheckoutController::class, 'submitPayment'])->name('checkout.retry');
    Route::get('/account', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/account/addresses', [AddressController::class, 'index'])->name('profile.addresses.index');
    Route::post('/account/addresses', [AddressController::class, 'store'])->middleware('storefront.view-only')->name('profile.addresses.store');
    Route::post('/account/addresses/checkout', [AddressController::class, 'storeFromCheckout'])->middleware('storefront.view-only')->name('profile.addresses.checkout');
    Route::put('/account/addresses/{address}', [AddressController::class, 'update'])->middleware('storefront.view-only')->name('profile.addresses.update');
    Route::delete('/account/addresses/{address}', [AddressController::class, 'destroy'])->middleware('storefront.view-only')->name('profile.addresses.destroy');
    Route::patch('/account/addresses/{address}/default', [AddressController::class, 'setDefault'])->middleware('storefront.view-only')->name('profile.addresses.default');
    Route::get('/account/favorites', [WishlistController::class, 'index'])->name('profile.favorites.index');
    Route::get('/account/following', [FollowingController::class, 'index'])->name('profile.following.index');
    Route::post('/account/following/toggle', [FollowingController::class, 'toggle'])->middleware('storefront.view-only')->name('profile.following.toggle');
    Route::get('/account/history', [HistoryController::class, 'index'])->name('profile.history.index');
    Route::delete('/account/history', [HistoryController::class, 'clear'])->middleware('storefront.view-only')->name('profile.history.clear');
    Route::delete('/account/history/{product}', [HistoryController::class, 'destroy'])->middleware('storefront.view-only')->name('profile.history.destroy');
    Route::get('/account/wallet', [WalletController::class, 'index'])->name('profile.wallet.index');
    Route::post('/account/wallet/top-up/generate', [WalletController::class, 'generateTopUp'])->middleware(['storefront.view-only', 'throttle:bakong-generate'])->name('profile.wallet.top-up.generate');
    Route::post('/account/wallet/top-up/check', [WalletController::class, 'checkTopUp'])->middleware(['storefront.view-only', 'throttle:bakong-check'])->name('profile.wallet.top-up.check');
    Route::get('/account/avatar', [ProfileController::class, 'avatar'])->name('profile.avatar');
    Route::get('/account/information', [ProfileController::class, 'information'])->name('profile.information');
    Route::put('/account/information', [ProfileController::class, 'updateInformation'])->middleware('storefront.view-only')->name('profile.information.update');
    Route::get('/account/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::put('/account/settings', [ProfileController::class, 'updateSettings'])->middleware('storefront.view-only')->name('profile.settings.update');
    Route::get('/account/orders', [OrderTrackingController::class, 'index'])->name('profile.orders');
    Route::get('/account/orders', [OrderTrackingController::class, 'index'])->name('account.orders');
    Route::post('/account/orders/{order}/receive', [OrderTrackingController::class, 'markReceived'])->middleware('storefront.view-only')->name('account.orders.receive');
    Route::get('/my-orders', [OrderTrackingController::class, 'index'])->name('my-orders.index');
    Route::get('/my-orders/{order}/invoice', [OrderTrackingController::class, 'invoice'])->name('my-orders.invoice');
    Route::get('/my-orders/{order}', [OrderTrackingController::class, 'show'])->name('my-orders.show');
    Route::post('/my-orders/{order}/returns', [OrderTrackingController::class, 'requestReturn'])->middleware('storefront.view-only')->name('my-orders.returns.store');
    Route::post('/my-orders/{order}/refund-requests', [OrderTrackingController::class, 'requestRefund'])->middleware('storefront.view-only')->name('my-orders.refund-requests.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:super_admin,admin,staff'])->group(function (): void {
    Route::middleware('admin.sensitive')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', BackendCategoryController::class)->except('show');
        Route::get('/users/recent', [BackendUserController::class, 'recent'])->name('users.recent');
        Route::resource('users', BackendUserController::class)->except('show');
        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/returns/{returnRequest}/accept', [ReturnRequestController::class, 'accept'])->name('returns.accept');
        Route::get('/reviews', [BackendReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review}/approve', [BackendReviewController::class, 'approve'])->name('reviews.approve');
        Route::delete('/reviews/{review}', [BackendReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('/returns', [OrderReturnController::class, 'index'])->name('returns.index');
        Route::patch('/returns/{orderReturn}', [OrderReturnController::class, 'updateStatus'])->name('returns.status');
        Route::get('/delivery', [DeliveryController::class, 'index'])->name('delivery.index');
        Route::put('/delivery', [DeliveryController::class, 'update'])->name('delivery.update');
        Route::resource('banners', BannerController::class)->except('show');
        Route::resource('journal', BackendJournalController::class)->except('show');
        Route::get('/settings', [StoreSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [StoreSettingController::class, 'update'])->name('settings.update');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/orders/export', [ReportController::class, 'exportOrders'])->name('reports.orders.export');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index');
        Route::middleware(RecordGrowthRequestMetrics::class)->group(function (): void {
            Route::get('/growth', [GrowthDashboardController::class, 'index'])->name('growth.index');
            Route::get('/growth/creators', [CreatorCampaignAdminController::class, 'index'])->name('growth.creators');
            Route::patch('/growth/creators/{creatorProfile}/review', [CreatorCampaignAdminController::class, 'reviewProfile'])->name('growth.creators.review');
            Route::post('/growth/campaigns', [CreatorCampaignAdminController::class, 'storeCampaign'])->name('growth.campaigns.store');
            Route::patch('/growth/campaigns/{creatorCampaign}/status', [CreatorCampaignAdminController::class, 'updateCampaignStatus'])->name('growth.campaigns.status');
            Route::patch('/growth/rewards/{creatorReward}/review', [CreatorCampaignAdminController::class, 'reviewReward'])->name('growth.rewards.review');
            Route::patch('/growth/rewards/{creatorReward}/paid', [CreatorCampaignAdminController::class, 'markRewardPaid'])->name('growth.rewards.paid');
            Route::get('/growth/local-offers', [LocalOfferAdminController::class, 'index'])->name('growth.local-offers');
            Route::post('/growth/stores', [LocalOfferAdminController::class, 'storeStore'])->name('growth.stores.store');
            Route::post('/growth/offers', [LocalOfferAdminController::class, 'storeOffer'])->name('growth.offers.store');
            Route::patch('/growth/offers/{localOffer}/toggle', [LocalOfferAdminController::class, 'toggleOffer'])->name('growth.offers.toggle');
        });
    });

    Route::resource('products', BackendProductController::class)->except(['show', 'destroy']);
    Route::patch('/products/{product}/discount', [BackendProductController::class, 'toggleDiscount'])
        ->middleware('admin.sensitive')
        ->name('products.discount');
    Route::delete('/products/{product}', [BackendProductController::class, 'destroy'])
        ->middleware('admin.sensitive')
        ->name('products.destroy');
    Route::get('/orders', [BackendOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/pending', [BackendOrderController::class, 'pending'])->name('orders.pending');
    Route::get('/orders/{order}/verify', [BackendOrderController::class, 'verify'])->name('orders.verify');
    Route::get('/orders/{order}/invoice', [BackendOrderController::class, 'invoice'])->name('orders.invoice');
    Route::post('/orders/{order}/confirm', [BackendOrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{order}/reject', [BackendOrderController::class, 'reject'])->name('orders.reject');
    Route::get('/orders/{order}', [BackendOrderController::class, 'show'])->name('orders.show');
    Route::get('/refunds', [BackendRefundRequestController::class, 'index'])->name('refunds.index');
    Route::patch('/refunds/{refundRequest}/approve', [BackendRefundRequestController::class, 'approve'])->name('refunds.approve');
    Route::patch('/refunds/{refundRequest}/reject', [BackendRefundRequestController::class, 'reject'])->name('refunds.reject');
    Route::patch('/orders/{order}/status', [BackendOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/delivery-exceptions', [DeliveryExceptionController::class, 'store'])->name('delivery-exceptions.store');
    Route::patch('/delivery-exceptions/{deliveryException}/resolve', [DeliveryExceptionController::class, 'resolve'])->name('delivery-exceptions.resolve');
    Route::patch('/coupons/{coupon}/toggle', [BackendCouponController::class, 'toggle'])
        ->middleware('admin.sensitive')
        ->name('coupons.toggle');
    Route::resource('coupons', BackendCouponController::class)->except(['show', 'destroy']);
    Route::delete('/coupons/{coupon}', [BackendCouponController::class, 'destroy'])
        ->middleware('admin.sensitive')
        ->name('coupons.destroy');
    Route::get('/contacts', [ContactMessageController::class, 'index'])->name('contacts.index');
    Route::patch('/contacts/{contactMessage}/read', [ContactMessageController::class, 'markRead'])->name('contacts.read');
    Route::delete('/contacts/{contactMessage}', [ContactMessageController::class, 'destroy'])
        ->middleware('admin.sensitive')
        ->name('contacts.destroy');
});

Route::get('/admin-panel/{path?}', fn (?string $path = null): RedirectResponse => redirect('/admin'.($path ? '/'.$path : '')))
    ->where('path', '.*')
    ->name('admin.legacy');

Route::prefix('cashier-panel')->name('cashier.')->middleware(['auth', 'role:super_admin,admin,cashier'])->group(function (): void {
    Route::get('/', [CashierPosController::class, 'index'])->name('index');
    Route::post('/checkout', [CashierPosController::class, 'checkout'])->name('checkout');
    Route::post('/refund-exchange', [CashierPosController::class, 'exchange'])->name('exchange');
});

Route::prefix('staff-panel')->name('staff-panel.')->middleware(['auth', 'role:super_admin,admin,staff'])->group(function (): void {
    Route::get('/', [StaffPanelController::class, 'index'])->name('index');
    Route::post('/products/{product}/stock', [StaffPanelController::class, 'adjustStock'])->name('stock');
    Route::patch('/orders/{order}', [StaffPanelController::class, 'updateOrder'])->name('orders.update');
    Route::put('/password', [StaffPanelController::class, 'changePassword'])->name('password');
});

Route::prefix('delivery-panel')->name('delivery-panel.')->middleware(['auth', 'role:super_admin,admin,staff,delivery'])->group(function (): void {
    Route::get('/', [BackendOrderController::class, 'index'])->name('index');
    Route::get('/orders/{order}', [BackendOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [BackendOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/delivery-exceptions', [DeliveryExceptionController::class, 'store'])->name('delivery-exceptions.store');
    Route::patch('/delivery-exceptions/{deliveryException}/resolve', [DeliveryExceptionController::class, 'resolve'])->name('delivery-exceptions.resolve');
});
