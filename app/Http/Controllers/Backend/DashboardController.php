<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\User;
use App\Models\UserEvent;
use App\Models\Variant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $eventLabels = [
            'ProductViewed' => 'Product views',
            'SearchPerformed' => 'Searches',
            'CartChanged' => 'Cart changes',
            'OrderCompleted' => 'Completed orders',
            'ReturnRequested' => 'Return requests',
        ];
        $eventCounts = UserEvent::query()
            ->whereIn('event_name', array_keys($eventLabels))
            ->selectRaw('event_name, COUNT(*) as event_count')
            ->groupBy('event_name')
            ->pluck('event_count', 'event_name');
        $marketingSignals = collect($eventLabels)
            ->map(fn (string $label, string $eventName): array => [
                'label' => $label,
                'count' => (int) $eventCounts->get($eventName, 0),
            ]);

        $viewCounts = [];
        foreach (UserEvent::query()->where('event_name', 'ProductViewed')->cursor() as $event) {
            $productId = $event->payload['product_id'] ?? null;
            if (is_numeric($productId)) {
                $viewCounts[(int) $productId] = ($viewCounts[(int) $productId] ?? 0) + 1;
            }
        }
        arsort($viewCounts);
        $viewCounts = array_slice($viewCounts, 0, 5, true);
        $viewedProducts = Product::query()->whereKey(array_keys($viewCounts))->get()->keyBy(fn (Product $product): int => (int) $product->getKey());
        $topViewedProducts = collect($viewCounts)
            ->map(fn (int $views, int|string $productId): array => [
                'product' => $viewedProducts->get((int) $productId),
                'views' => $views,
            ])
            ->filter(fn (array $item): bool => $item['product'] !== null)
            ->values();
        $recentSearches = UserEvent::query()
            ->where('event_name', 'SearchPerformed')
            ->latest('created_at')
            ->take(8)
            ->get()
            ->map(fn (UserEvent $event): string => (string) ($event->payload['query'] ?? ''))
            ->filter()
            ->values();
        $endDate = today();
        $startDate = $endDate->copy()->subDays(13);
        $dailyRevenueByDate = Order::query()
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate->copy()->startOfDay(), $endDate->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as sales_date, SUM(total) as total')
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('sales_date');
        $salesByDay = collect(range(0, 13))->map(function (int $daysFromStart) use ($startDate, $dailyRevenueByDate): array {
            $date = $startDate->copy()->addDays($daysFromStart);

            return [
                'label' => $date->format('M j'),
                'total' => (float) ($dailyRevenueByDate->get($date->toDateString())?->total ?? 0),
            ];
        });
        $topSellingProducts = OrderItem::query()
            ->join('orders as sales_orders', 'sales_orders.order_id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.product_id', '=', 'order_items.product_id')
            ->where('sales_orders.payment_status', 'paid')
            ->selectRaw('COALESCE(products.name, products.product_name, MAX(order_items.product_name), ?) as product_name, SUM(order_items.quantity) as units_sold, SUM(order_items.quantity * order_items.unit_price) as revenue', ['Product'])
            ->groupBy('order_items.product_id', 'products.name', 'products.product_name')
            ->orderByDesc('units_sold')
            ->orderByDesc('revenue')
            ->limit(5)
            ->get();
        $paymentMethodLabels = [
            'khqr' => 'KHQR',
            'wallet' => 'Wallet',
            'bank_transfer' => 'Bank transfer',
            'cod' => 'Cash on delivery',
        ];
        $paymentMethodStats = Order::query()
            ->whereIn('payment_method', array_keys($paymentMethodLabels))
            ->selectRaw('payment_method, COUNT(*) as order_count, COALESCE(SUM(total), 0) as total_amount')
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');
        $paymentMethods = collect($paymentMethodLabels)->map(function (string $label, string $method) use ($paymentMethodStats): array {
            $stats = $paymentMethodStats->get($method);

            return [
                'key' => $method,
                'label' => $label,
                'count' => (int) ($stats?->order_count ?? 0),
                'total' => (float) ($stats?->total_amount ?? 0),
            ];
        })->values();
        $lowStockProducts = Product::query()
            ->where('stock', '<=', 5)
            ->whereDoesntHave('variants')
            ->orderBy('stock')
            ->take(8)
            ->get();
        $lowStockVariants = Variant::query()
            ->with('product')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(8)
            ->get();
        $lowStockItems = $lowStockProducts
            ->map(fn (Product $product): array => [
                'product' => $product,
                'product_name' => $product->name,
                'variant' => null,
                'stock' => $product->stock,
            ])
            ->concat($lowStockVariants->map(fn (Variant $variant): array => [
                'product' => $variant->product,
                'product_name' => $variant->product?->name ?? 'Unknown product',
                'variant' => trim(implode(' / ', array_filter([$variant->size, $variant->color]))),
                'stock' => (int) $variant->stock,
            ]))
            ->sortBy('stock')
            ->take(12)
            ->values();

        return view('backend.dashboard.index', [
            'grossRevenue' => Order::query()->whereIn('payment_status', ['paid', 'refunded'])->sum('total'),
            'netRevenue' => Order::query()->where('payment_status', 'paid')->sum('total'),
            'activeCustomers' => User::query()->whereIn('role', ['customer', 'user'])->where('status', 'active')->count(),
            'orders' => Order::with(['user', 'items'])->latest()->take(8)->get(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'pendingReturns' => OrderReturn::query()->where('status', 'pending')->count(),
            'lowStockItems' => $lowStockItems,
            'activity' => ActivityLog::with('user')->latest()->take(6)->get(),
            'salesByDay' => $salesByDay,
            'topSellingProducts' => $topSellingProducts,
            'paymentMethods' => $paymentMethods,
            'topViewedProducts' => $topViewedProducts,
            'recentSearches' => $recentSearches,
            'marketingSignals' => $marketingSignals,
        ]);
    }
}
