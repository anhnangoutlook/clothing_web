<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessEventAggregate extends Model
{
    protected $fillable = ['metric_date', 'event_name', 'source', 'event_count'];

    protected function casts(): array
    {
        return [
            'metric_date' => 'date',
            'event_count' => 'integer',
        ];
    }
}
