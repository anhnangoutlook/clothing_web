<?php

namespace App\Services;

use App\Models\StoreSetting;
use Illuminate\Support\Collection;

class DeliveryPricing
{
    public function quote(float $subtotal, ?Collection $settings = null): array
    {
        $settings ??= StoreSetting::query()->pluck('value', 'key');

        $deliveryFeeSetting = $settings->get('delivery_fee');
        $deliveryFee = is_numeric($deliveryFeeSetting)
            ? max(0, (float) $deliveryFeeSetting)
            : 2.50;
        $freeDeliveryEnabled = filter_var($settings->get('free_delivery_enabled', '0'), FILTER_VALIDATE_BOOLEAN);
        $freeDeliveryMinOrderSetting = $settings->get('free_delivery_min_order');
        $freeDeliveryMinOrder = is_numeric($freeDeliveryMinOrderSetting)
            ? max(0, (float) $freeDeliveryMinOrderSetting)
            : 50.00;
        $freeDelivery = $freeDeliveryEnabled
            || ($freeDeliveryMinOrder > 0 && $subtotal >= $freeDeliveryMinOrder);
        $estimatedText = trim((string) $settings->get('delivery_estimated_text', ''));

        return [
            'deliveryFee' => $freeDelivery ? 0.0 : $deliveryFee,
            'freeDelivery' => $freeDelivery,
            'freeDeliveryMinOrder' => $freeDeliveryMinOrder,
            'remainingForFreeDelivery' => ! $freeDeliveryEnabled && $freeDeliveryMinOrder > 0 && ! $freeDelivery
                ? round($freeDeliveryMinOrder - $subtotal, 2)
                : null,
            'deliveryEstimatedText' => $estimatedText !== ''
                ? $estimatedText
                : '1-2 business days in Phnom Penh, 2-4 days for provinces',
        ];
    }
}
