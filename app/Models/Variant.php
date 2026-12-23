<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Variant extends Model
{
    use HasFactory;

    protected $primaryKey = 'variant_id';

    protected $fillable = ['product_id', 'size', 'color', 'stock', 'price', 'image_url'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function getIdAttribute(): ?int
    {
        return $this->getKey();
    }

    public function availableStock(): int
    {
        return max(0, (int) $this->stock);
    }

    public function getAvailableStockAttribute(): int
    {
        return $this->availableStock();
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}
