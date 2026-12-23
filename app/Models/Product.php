<?php

namespace App\Models;

use App\Services\CatalogCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    protected $primaryKey = 'product_id';

    protected $attributes = [
        'discount_enabled' => true,
    ];

    protected static function booted(): void
    {
        static::saved(fn () => DB::afterCommit(fn () => app(CatalogCache::class)->invalidate()));
        static::deleted(fn () => DB::afterCommit(fn () => app(CatalogCache::class)->invalidate()));
    }

    protected $fillable = [
        'category_id',
        'product_name',
        'name',
        'description',
        'price',
        'cost_price',
        'discount_price',
        'discount_enabled',
        'flash_sale_price',
        'flash_sale_ends_at',
        'stock',
        'stock_quantity',
        'slug',
        'sku',
        'gender',
        'image',
        'sizes',
        'colors',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'cost_price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'discount_enabled' => 'boolean',
            'flash_sale_price' => 'decimal:2',
            'flash_sale_ends_at' => 'datetime',
            'sizes' => 'array',
            'colors' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function getIdAttribute(): ?int
    {
        return $this->getKey();
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['name'] ?? $this->attributes['product_name'] ?? null;
    }

    public function setNameAttribute(?string $value): void
    {
        $this->attributes['name'] = $value;
        $this->attributes['product_name'] = $value;
    }

    public function getProductNameAttribute(): ?string
    {
        return $this->name;
    }

    public function setStockAttribute(int|string|null $value): void
    {
        $this->attributes['stock'] = $value;
        $this->attributes['stock_quantity'] = $value;
    }

    public function getStockAttribute(): int
    {
        return (int) ($this->attributes['stock'] ?? $this->attributes['stock_quantity'] ?? 0);
    }

    public function availableStock(): int
    {
        $stock = max(0, $this->stock);

        if (! $this->relationLoaded('variants')) {
            return $stock;
        }

        if ($this->variants->isEmpty()) {
            return $stock;
        }

        return max(0, min($stock, $this->variants->sum(
            fn (Variant $variant): int => $variant->availableStock(),
        )));
    }

    public function getAvailableStockAttribute(): int
    {
        return $this->availableStock();
    }

    public function isFlashSaleActive(): bool
    {
        $regularPrice = max(0, (float) $this->price);
        $flashSalePrice = (float) $this->flash_sale_price;

        return $this->discount_enabled
            && $flashSalePrice > 0
            && $flashSalePrice < $regularPrice
            && $this->flash_sale_ends_at?->isFuture() === true;
    }

    public function effectivePrice(): float
    {
        $regularPrice = max(0, (float) $this->price);

        if (! $this->discount_enabled) {
            return $regularPrice;
        }

        if ($this->isFlashSaleActive()) {
            return max(0, min($regularPrice, (float) $this->flash_sale_price));
        }

        if ($this->discount_price === null) {
            return $regularPrice;
        }

        $discountPrice = (float) $this->discount_price;

        return $discountPrice >= 0 && $discountPrice < $regularPrice
            ? $discountPrice
            : $regularPrice;
    }

    public function hasActiveDiscount(): bool
    {
        return $this->effectivePrice() < max(0, (float) $this->price);
    }

    public function getEffectivePriceAttribute(): float
    {
        return $this->effectivePrice();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(Variant::class, 'product_id', 'product_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'product_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'product_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'product_id', 'product_id');
    }
}
