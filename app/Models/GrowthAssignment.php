<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowthAssignment extends Model
{
    protected $fillable = [
        'campaign_type',
        'campaign_id',
        'subject_type',
        'subject_id',
        'group_name',
        'assigned_at',
    ];

    protected function casts(): array
    {
        return ['assigned_at' => 'datetime'];
    }
}
