<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowthRequestMetric extends Model
{
    protected $fillable = [
        'metric_date',
        'route_name',
        'status_class',
        'request_count',
        'error_count',
        'total_latency_ms',
        'max_latency_ms',
    ];

    protected function casts(): array
    {
        return [
            'metric_date' => 'date',
            'status_class' => 'integer',
            'request_count' => 'integer',
            'error_count' => 'integer',
            'total_latency_ms' => 'integer',
            'max_latency_ms' => 'integer',
        ];
    }
}
