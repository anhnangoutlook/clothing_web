<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    protected $primaryKey = 'journal_id';

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'image_url',
        'is_active',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}
