<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsentPreference extends Model
{
    protected $fillable = [
        'subject_type',
        'subject_id',
        'purpose',
        'channel',
        'granted',
        'policy_version',
        'consented_at',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'granted' => 'boolean',
            'consented_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }
}
