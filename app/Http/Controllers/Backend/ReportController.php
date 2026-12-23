<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('backend.reports.index', [
            'orders' => Order::with('user')->latest()->paginate(15),
            'sales' => Order::where('payment_status', 'paid')->sum('total'),
            'products' => Product::count(),
        ]);
    }

    public function export(): Response
    {
        $rows = Order::with('user')->latest()->get();
        $content = "Order,Customer,Status,Payment,Total,Date\n";
        foreach ($rows as $order) {
            $content .= implode(',', array_map(fn ($value) => '"'.str_replace('"', '""', (string) $value).'"', [
                $order->order_number, $order->user?->name ?? 'Walk-in', $order->status, $order->payment_status, $order->total, $order->created_at->toDateString(),
            ]))."\n";
        }

        return response($content, 200, ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="sales-report.csv"']);
    }

    public function exportOrders(Request $request): StreamedResponse
    {
        $dateRules = [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ];

        if ($request->filled('from')) {
            $dateRules['to'][] = 'after_or_equal:from';
        }

        $validated = $request->validate($dateRules);
        $orders = Order::query()
            ->leftJoin('users', 'users.user_id', '=', 'orders.user_id')
            ->select([
                'orders.order_id',
                'orders.order_number',
                'orders.created_at',
                'orders.shipping_name',
                'users.name as customer_name',
                'orders.payment_method',
                'orders.payment_status',
                'orders.status',
                'orders.subtotal',
                'orders.discount_amount',
                'orders.total',
            ])
            ->when($validated['from'] ?? null, fn (Builder $query, string $from): Builder => $query->whereDate('orders.created_at', '>=', $from))
            ->when($validated['to'] ?? null, fn (Builder $query, string $to): Builder => $query->whereDate('orders.created_at', '<=', $to))
            ->orderBy('orders.created_at')
            ->orderBy('orders.order_id');
        $spreadsheetSafeText = static function (?string $value): string {
            $value ??= '';

            return preg_match('/^[\t\r\n ]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
        };

        return response()->streamDownload(function () use ($orders, $spreadsheetSafeText): void {
            $stream = fopen('php://output', 'w');

            if ($stream === false) {
                throw new RuntimeException('Unable to open the CSV output stream.');
            }

            try {
                fputcsv($stream, [
                    'Order Number',
                    'Date',
                    'Customer',
                    'Payment Method',
                    'Payment Status',
                    'Order Status',
                    'Subtotal',
                    'Discount',
                    'Total',
                ], ',', '"', '');

                foreach ($orders->cursor() as $order) {
                    fputcsv($stream, [
                        $spreadsheetSafeText($order->order_number),
                        $order->created_at?->format('Y-m-d H:i:s') ?? '',
                        $spreadsheetSafeText($order->shipping_name ?: $order->customer_name ?: 'Walk-in'),
                        $spreadsheetSafeText($order->payment_method),
                        $spreadsheetSafeText($order->payment_status),
                        $spreadsheetSafeText($order->status),
                        number_format((float) $order->subtotal, 2, '.', ''),
                        number_format((float) $order->discount_amount, 2, '.', ''),
                        number_format((float) $order->total, 2, '.', ''),
                    ], ',', '"', '');
                }
            } finally {
                fclose($stream);
            }
        }, 'orders-report-'.now()->toDateString().'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
