<?php

namespace App\Support;

use App\Models\StoreSetting;
use Illuminate\Support\HtmlString;

class CurrencyFormatter
{
    public static function format(int|float|string|null $amount): string
    {
        $value = (float) $amount;

        if (session('currency', 'USD') === 'KHR') {
            $exchangeRate = request()->attributes->get('currency_exchange_rate');
            if (! is_numeric($exchangeRate)) {
                $exchangeRate = StoreSetting::query()->where('key', 'currency_exchange_rate')->value('value') ?? 4100;
                request()->attributes->set('currency_exchange_rate', (float) $exchangeRate);
            }

            return '៛'.number_format(round($value * (float) $exchangeRate), 0);
        }

        return '$'.number_format($value, 2);
    }

    public static function render(int|float|string|null $amount): HtmlString
    {
        $value = (float) $amount;

        return new HtmlString(
            '<span data-price-usd="'.e(number_format($value, 6, '.', '')).'">'.e(self::format($value)).'</span>'
        );
    }
}
