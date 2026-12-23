<?php

namespace App\Providers;

use App\Models\StoreSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\View\View as ViewInstance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::directive('price', fn (string $expression): string => '<?php echo \App\Support\CurrencyFormatter::render('.$expression.'); ?>');

        RateLimiter::for('auth', function (Request $request): Limit {
            $identity = Str::lower((string) $request->input('login', $request->input('email', '')));

            return Limit::perMinute(5)->by($identity.'|'.$request->ip());
        });

        RateLimiter::for('checkout', function (Request $request): Limit {
            return Limit::perMinute(6)->by(($request->user()?->getAuthIdentifier() ?? $request->ip()).'|checkout');
        });

        RateLimiter::for('bakong-generate', function (Request $request): Limit {
            return Limit::perMinute(12)->by(($request->user()?->getAuthIdentifier() ?? $request->ip()).'|bakong-generate');
        });

        RateLimiter::for('bakong-check', function (Request $request): Limit {
            return Limit::perMinute(30)->by(($request->user()?->getAuthIdentifier() ?? $request->ip()).'|bakong-check');
        });

        RateLimiter::for('webhook', function (Request $request): Limit {
            return Limit::perMinute(120)->by('stripe|'.$request->ip());
        });

        RateLimiter::for('mobile-auth', function (Request $request): Limit {
            return Limit::perMinute(5)->by(Str::lower($request->string('email')->toString()).'|'.$request->ip());
        });

        RateLimiter::for('growth-referral', function (Request $request): Limit {
            return Limit::perMinute(20)->by(($request->user()?->getAuthIdentifier() ?? 'guest').'|'.$request->ip());
        });

        RateLimiter::for('growth-redemption', function (Request $request): Limit {
            return Limit::perMinute(6)->by(($request->user()?->getAuthIdentifier() ?? 'guest').'|'.$request->ip());
        });

        $provideStoreSettings = function (ViewInstance $view): void {
            $settings = request()->attributes->get('store_settings');
            if ($settings === null) {
                $settings = StoreSetting::pluck('value', 'key');
                request()->attributes->set('store_settings', $settings);
            }

            $view->with('storeSettings', $settings);
        };
        View::composer([
            'backend.layouts.master',
            'frontend.layouts.master',
            'frontend.content.about',
            'frontend.content.contact',
            'frontend.home.index',
            'frontend.catalog.index',
            'frontend.product.show',
            'frontend.cart.index',
            'frontend.checkout.payment',
            'frontend.checkout.payment_success',
            'frontend.privacy.preferences',
            'frontend.profile.orders',
            'frontend.profile.order-detail',
            'shared.invoice',
        ], $provideStoreSettings);
    }
}
