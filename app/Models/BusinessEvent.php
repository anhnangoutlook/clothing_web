<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessEvent extends Model
{
    protected $primaryKey = 'event_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'event_id',
        'event_name',
        'schema_version',
        'actor_type',
        'actor_id',
        'object_type',
        'object_id',
        'source',
        'consent_purpose',
        'consent_channel',
        'consent_granted',
        'consent_preference_id',
        'correlation_id',
        'properties',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'schema_version' => 'integer',
            'consent_granted' => 'boolean',
            'properties' => 'array',
            'occurred_at' => 'datetime',
        ];
    }

    public function consentPreference(): BelongsTo
    {
        return $this->belongsTo(ConsentPreference::class);
    }
}
