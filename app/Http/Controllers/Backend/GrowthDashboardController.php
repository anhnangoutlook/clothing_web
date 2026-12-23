<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BusinessEvent;
use App\Models\BusinessEventAggregate;
use App\Models\ConsentPreference;
use App\Models\CreatorReward;
use App\Models\GrowthAssignment;
use App\Models\GrowthRequestMetric;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GrowthDashboardController extends Controller
{
    public function index(): View
    {
        $since = now()->subDays(30);
        $requestMetrics = GrowthRequestMetric::query()
            ->where('metric_date', '>=', $since->toDateString())
            ->selectRaw('SUM(request_count) as requests, SUM(error_count) as errors, SUM(total_latency_ms) as total_latency, MAX(max_latency_ms) as max_latency')
            ->first();
        $requests = (int) ($requestMetrics->requests ?? 0);
        $errors = (int) ($requestMetrics->errors ?? 0);
        $guardrails = [
            'request_count' => $requests,
            'error_rate' => $requests === 0 ? 0 : round($errors / $requests * 100, 2),
            'average_latency' => $requests === 0 ? 0 : round((int) $requestMetrics->total_latency / $requests),
            'max_latency' => (int) ($requestMetrics->max_latency ?? 0),
        ];

        $margin = DB::table('order_items')
            ->join('orders', 'orders.order_id', '=', 'order_items.order_id')
            ->where('orders.created_at', '>=', $since)
            ->where('orders.payment_status', 'paid')
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->whereNotNull('order_items.unit_cost')
            ->where('orders.subtotal', '>', 0)
            ->selectRaw('SUM(order_items.quantity * order_items.unit_price * CASE WHEN orders.discount_amount < orders.subtotal THEN (orders.subtotal - orders.discount_amount) / orders.subtotal ELSE 0 END) as net_revenue')
            ->selectRaw('SUM(order_items.quantity * order_items.unit_cost) as cost_of_goods')
            ->selectRaw('COUNT(*) as known_cost_lines')
            ->first();
        $eligibleLineCount = DB::table('order_items')
            ->join('orders', 'orders.order_id', '=', 'order_items.order_id')
            ->where('orders.created_at', '>=', $since)
            ->where('orders.payment_status', 'paid')
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->count();
        $netRevenue = (float) ($margin->net_revenue ?? 0);
        $costOfGoods = (float) ($margin->cost_of_goods ?? 0);

        $paidOrders = Order::query()
            ->where('created_at', '>=', $since)
            ->whereIn('payment_status', ['paid', 'refunded'])
            ->where('status', '!=', 'cancelled')
            ->count();
        $returnedOrders = Order::query()
            ->where('created_at', '>=', $since)
            ->whereIn('payment_status', ['paid', 'refunded'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($query): void {
                $query->whereHas('orderReturns', fn ($returns) => $returns->where('status', 'refunded'))
                    ->orWhereHas('returnRequests', fn ($returns) => $returns->where('status', 'accepted'))
                    ->orWhereHas('refundRequests', fn ($refunds) => $refunds->where('status', 'completed')->where('solution_type', '!=', 'replacement'));
            })
            ->count();
        $guardrails['return_rate'] = $paidOrders === 0 ? 0 : round($returnedOrders / $paidOrders * 100, 2);
        $guardrails['margin_rate'] = $netRevenue <= 0 ? null : round(($netRevenue - $costOfGoods) / $netRevenue * 100, 2);
        $guardrails['cost_coverage'] = $eligibleLineCount === 0 ? 0 : round((int) $margin->known_cost_lines / $eligibleLineCount * 100, 2);

        $optOuts = ConsentPreference::query()
            ->where('granted', false)
            ->where('updated_at', '>=', $since)
            ->selectRaw('purpose, channel, COUNT(*) as decisions')
            ->groupBy('purpose', 'channel')
            ->orderBy('purpose')
            ->get();
        $trackedEvents = BusinessEvent::query()
            ->where('occurred_at', '>=', $since)
            ->selectRaw('event_name, COUNT(*) as event_count')
            ->groupBy('event_name')
            ->pluck('event_count', 'event_name');
        $aggregateEvents = BusinessEventAggregate::query()
            ->where('metric_date', '>=', $since->toDateString())
            ->selectRaw('event_name, SUM(event_count) as event_count')
            ->groupBy('event_name')
            ->pluck('event_count', 'event_name');
        $eventCounts = $trackedEvents->keys()
            ->merge($aggregateEvents->keys())
            ->unique()
            ->mapWithKeys(fn (string $eventName): array => [
                $eventName => (int) $trackedEvents->get($eventName, 0) + (int) $aggregateEvents->get($eventName, 0),
            ])
            ->sortKeys();
        $holdoutGroups = GrowthAssignment::query()
            ->leftJoin('growth_assignment_outcomes', 'growth_assignment_outcomes.growth_assignment_id', '=', 'growth_assignments.id')
            ->where('growth_assignments.assigned_at', '>=', $since)
            ->select(
                'growth_assignments.campaign_type',
                'growth_assignments.campaign_id',
                'growth_assignments.group_name',
            )
            ->selectRaw('COUNT(DISTINCT growth_assignments.id) as assigned')
            ->selectRaw('COUNT(DISTINCT CASE WHEN growth_assignment_outcomes.completed_at IS NOT NULL THEN growth_assignment_outcomes.id END) as completed_orders')
            ->groupBy('growth_assignments.campaign_type', 'growth_assignments.campaign_id', 'growth_assignments.group_name')
            ->orderBy('growth_assignments.campaign_type')
            ->get();
        $rewardTotals = CreatorReward::query()
            ->selectRaw('status, SUM(amount) as total_amount, COUNT(*) as reward_count')
            ->groupBy('status')
            ->get();

        return view('backend.growth.index', compact(
            'guardrails',
            'netRevenue',
            'costOfGoods',
            'optOuts',
            'eventCounts',
            'holdoutGroups',
            'rewardTotals',
        ));
    }
}
