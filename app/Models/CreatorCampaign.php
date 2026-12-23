<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreatorCampaign extends Model
{
    protected $fillable = [
        'creator_profile_id',
        'created_by',
        'name',
        'brief',
        'terms',
        'disclosure_text',
        'status',
        'starts_at',
        'ends_at',
        'attribution_window_days',
        'reward_type',
        'reward_value',
        'hold_days',
        'holdout_percent',
        'terms_accepted_at',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'approved_at' => 'datetime',
            'reward_value' => 'decimal:2',
            'attribution_window_days' => 'integer',
            'hold_days' => 'integer',
            'holdout_percent' => 'integer',
        ];
    }

    public function creatorProfile(): BelongsTo
    {
        return $this->belongsTo(CreatorProfile::class);
    }

    public function referralCodes(): HasMany
    {
        return $this->hasMany(ReferralCode::class);
    }

    public function attributions(): HasMany
    {
        return $this->hasMany(ReferralAttribution::class);
    }
}
