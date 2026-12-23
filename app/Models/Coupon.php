<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Coupon extends Model
{
    protected $primaryKey = 'coupon_id';

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'max_uses',
        'used_count',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'datetime',
            'valid_from' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Coupon $coupon): void {
            $coupon->code = Str::upper(trim((string) $coupon->code));
            $coupon->discount_percentage = $coupon->type === 'percent' ? $coupon->value : 0;
            $coupon->valid_from ??= now();
            $coupon->valid_until = $coupon->expires_at ?? now()->addYears(100);
        });
    }

    public function isAvailableFor(float $subtotal): bool
    {
        return $this->is_active
            && $this->valid_from->lte(now())
            && ($this->expires_at === null || $this->expires_at->isFuture())
            && ($this->max_uses === null || $this->used_count < $this->max_uses)
            && $subtotal >= (float) $this->min_order_amount;
    }

    public function discountFor(float $subtotal): float
    {
        $discount = $this->type === 'percent'
            ? $subtotal * (float) $this->value / 100
            : (float) $this->value;

        return round(min($subtotal, $discount), 2);
    }
}
