<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreatorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'public_name',
        'social_handle',
        'website_url',
        'bio',
        'disclosure_text',
        'terms_version',
        'terms_accepted_at',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_note',
    ];

    protected function casts(): array
    {
        return [
            'terms_accepted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(CreatorCampaign::class);
    }

    public function rewards(): HasMany
    {
        return $this->hasMany(CreatorReward::class);
    }

    public function followers(): HasMany
    {
        return $this->hasMany(CreatorFollow::class);
    }
}
