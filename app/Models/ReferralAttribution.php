<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ReferralAttribution extends Model
{
    protected $fillable = [
        'referral_code_id',
        'creator_campaign_id',
        'creator_profile_id',
        'order_id',
        'user_id',
        'device_hash',
        'status',
        'attributed_at',
        'expires_at',
        'correlation_id',
    ];

    protected function casts(): array
    {
        return [
            'attributed_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function referralCode(): BelongsTo
    {
        return $this->belongsTo(ReferralCode::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(CreatorCampaign::class, 'creator_campaign_id');
    }

    public function creatorProfile(): BelongsTo
    {
        return $this->belongsTo(CreatorProfile::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function reward(): HasOne
    {
        return $this->hasOne(CreatorReward::class);
    }
}
