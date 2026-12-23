<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocalOffer extends Model
{
    protected $fillable = [
        'local_store_id',
        'title',
        'description',
        'offer_type',
        'offer_value',
        'starts_at',
        'ends_at',
        'stock_limit',
        'stock_claimed',
        'max_redemptions',
        'redemptions_count',
        'holdout_percent',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'offer_value' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'stock_limit' => 'integer',
            'stock_claimed' => 'integer',
            'max_redemptions' => 'integer',
            'redemptions_count' => 'integer',
            'holdout_percent' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(LocalStore::class, 'local_store_id');
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(LocalOfferRedemption::class);
    }
}
