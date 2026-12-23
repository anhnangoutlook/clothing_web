<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class GrowthMetricsService
{
    public function recordRequest(string $routeName, int $statusCode, int $latencyMilliseconds): void
    {
        $routeName = mb_substr($routeName, 0, 120);
        $statusClass = intdiv($statusCode, 100) * 100;
        $latencyMilliseconds = max(0, min($latencyMilliseconds, 600000));
        $date = now()->toDateString();
        $now = now();

        DB::table('growth_request_metrics')->insertOrIgnore([
            'metric_date' => $date,
            'route_name' => $routeName,
            'status_class' => $statusClass,
            'request_count' => 0,
            'error_count' => 0,
            'total_latency_ms' => 0,
            'max_latency_ms' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('growth_request_metrics')
            ->where('metric_date', $date)
            ->where('route_name', $routeName)
            ->where('status_class', $statusClass)
            ->update([
                'request_count' => DB::raw('request_count + 1'),
                'error_count' => DB::raw('error_count + '.($statusCode >= 400 ? '1' : '0')),
                'total_latency_ms' => DB::raw('total_latency_ms + '.$latencyMilliseconds),
                'max_latency_ms' => DB::raw('CASE WHEN max_latency_ms < '.$latencyMilliseconds.' THEN '.$latencyMilliseconds.' ELSE max_latency_ms END'),
                'updated_at' => $now,
            ]);
    }
}
