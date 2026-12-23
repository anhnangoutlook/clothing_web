<?php

namespace App\Http\Controllers\Backend;

use App\Events\OrderCompleted;
use App\Events\OrderFulfillmentRequested;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Notifications\OrderActivityNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $dateRules = [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ];

        if ($request->filled('from')) {
            $dateRules['to'][] = 'after_or_equal:from';
        }

        $request->validate($dateRules);
        $orders = Order::with(['user', 'items'])
            ->when($request->filled('search'), function ($query) use ($request): void {
                $term = '%'.$request->string('search')->toString().'%';
                $query->where(function ($builder) use ($term): void {
                    $builder->where('order_number', 'like', $term)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $term)->orWhere('email', 'like', $term));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('created_at', '>=', $request->string('from')->toString()))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('created_at', '<=', $request->string('to')->toString()))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('backend.orders.index', compact('orders'));
    }

    public function pending(Request $request): View
    {
        $orders = Order::with(['user', 'items'])
            ->when($request->input('tab') !== 'all', fn ($query) => $query->where('payment_method', 'bank_transfer')->where('payment_status', 'pending'))
            ->when($request->filled('search'), fn ($query) => $query->where('order_number', 'like', '%'.$request->string('search')->toString().'%'))
            ->latest()->paginate(12)->withQueryString();

        return view('backend.orders.pending', compact('orders'));
    }

    public function verify(Order $order): View
    {
        return view('backend.orders.verify', ['order' => $order->load(['user', 'items'])]);
    }

    public function show(Order $order): View
    {
        return view('backend.orders.show', [
            'order' => $order->load([
                'user',
                'items',
                'refundRequests' => fn ($query) => $query->with(['order', 'user'])->latest(),
                'deliveryExceptions' => fn ($query) => $query->latest(),
                'statusHistories' => fn ($query) => $query->orderBy('created_at')->orderBy('order_status_history_id'),
            ]),
        ]);
    }

    public function invoice(Order $order): View
    {
        return view('shared.invoice', [
            'order' => $order->load(['user', 'items']),
        ]);
    }

    public function confirm(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        abort_unless($order->payment_method === 'bank_transfer', 422, 'Only bank transfer payments require verification.');
        abort_unless($order->payment_slip, 422, 'Upload a payment slip before verifying this payment.');
        $transactionId = $order->getAttribute('transaction_id') ?? $order->order_number;
        DB::transaction(function () use ($order, &$transactionId): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            abort_unless($lockedOrder->payment_status === 'pending', 422, 'Only pending payments can be confirmed.');
            $previousStatus = $lockedOrder->status;
            $lockedOrder->update([
                'payment_status' => 'paid',
                'payment_verified_at' => now(),
                'status' => 'preparing',
            ]);
            $lockedOrder->inventoryReservations()->whereNull('released_at')->update(['committed_at' => now()]);
            ActivityLog::record('payment_approved', 'Approved bank transfer payment for order '.$lockedOrder->order_number.'.', $lockedOrder);

            if ($previousStatus !== $lockedOrder->status) {
                ActivityLog::record('order_status_updated', 'Updated order '.$lockedOrder->order_number.' status from '.$previousStatus.' to '.$lockedOrder->status.'.', $lockedOrder);
            }

            $transactionId = $lockedOrder->getAttribute('transaction_id') ?? $lockedOrder->order_number;
        }, attempts: 3);
        event(new OrderFulfillmentRequested((int) $order->getKey(), $transactionId));
        $order->user?->notify(new OrderActivityNotification(
            'Bank transfer approved',
            'Your bank transfer for order '.$order->order_number.' was approved and the order is being prepared.',
            route('my-orders.show', $order),
            'payment_approved',
            (int) $order->getKey(),
        ));

        if ($request->expectsJson() || $request->ajax()) {
            $order->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Payment confirmed.',
                'paymentStatus' => $order->payment_status,
                'status' => $order->status,
                'statusLabel' => $order->status === 'preparing' ? 'Processing' : ucfirst($order->status),
                'statusUpdatedAt' => $order->updated_at?->format('M d, Y H:i'),
            ]);
        }

        return to_route('admin.orders.pending')->with('success', 'Payment confirmed.');
    }

    public function reject(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        abort_unless($order->payment_method === 'bank_transfer', 422, 'Only bank transfer payments can be rejected.');
        abort_unless($order->payment_status === 'pending', 422, 'Only pending payments can be rejected.');

        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            abort_unless($lockedOrder->payment_status === 'pending', 422, 'Only pending payments can be rejected.');

            $previousStatus = $lockedOrder->status;
            $lockedOrder->update([
                'payment_status' => 'failed',
                'status' => 'cancelled',
            ]);

            ActivityLog::record('payment_rejected', 'Rejected bank transfer payment for order '.$lockedOrder->order_number.'.', $lockedOrder);

            if ($previousStatus !== $lockedOrder->status) {
                ActivityLog::record('order_status_updated', 'Updated order '.$lockedOrder->order_number.' status from '.$previousStatus.' to '.$lockedOrder->status.'.', $lockedOrder);
            }
        }, attempts: 3);
        $order->user?->notify(new OrderActivityNotification(
            'Bank transfer rejected',
            'Your bank transfer for order '.$order->order_number.' was rejected.',
            route('my-orders.show', $order),
            'payment_rejected',
            (int) $order->getKey(),
        ));

        if ($request->expectsJson() || $request->ajax()) {
            $order->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Payment rejected.',
                'paymentStatus' => $order->payment_status,
                'status' => $order->status,
                'statusLabel' => ucfirst($order->status),
                'statusUpdatedAt' => $order->updated_at?->format('M d, Y H:i'),
            ]);
        }

        return to_route('admin.orders.pending')->with('success', 'Payment rejected.');
    }

    public function updateStatus(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,preparing,shipped,completed,cancelled'],
            'courier_name' => ['nullable', 'string', 'max:255'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
        ]);
        $completedOrder = null;
        $statusUpdatedOrder = null;
        DB::transaction(function () use ($order, $request, $validated, &$completedOrder, &$statusUpdatedOrder): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            $previousStatus = $lockedOrder->status;
            $statusChanged = $previousStatus !== $validated['status'];
            if ($statusChanged && $validated['status'] === 'shipped') {
                $nextAttempt = (int) $lockedOrder->delivery_attempt_count + 1;
                abort_if($nextAttempt > 3, 422, 'The maximum number of delivery attempts has been reached.');
                $updates = ['status' => $validated['status'], 'delivery_attempt_count' => $nextAttempt];
            } else {
                $updates = ['status' => $validated['status']];
            }
            if ($statusChanged && $validated['status'] === 'completed') {
                abort_unless($lockedOrder->payment_status === 'paid' || in_array($lockedOrder->payment_method, ['cash', 'cod'], true), 422, 'Only paid orders or cash-on-delivery orders can be completed.');
            }
            foreach (['courier_name', 'tracking_number'] as $shippingField) {
                if ($request->exists($shippingField) && \array_key_exists($shippingField, $validated)) {
                    $updates[$shippingField] = $validated[$shippingField];
                }
            }

            $shippingDetailsChanged = false;
            $shippingChanges = [];
            foreach (['courier_name', 'tracking_number'] as $shippingField) {
                if (\array_key_exists($shippingField, $updates) && $lockedOrder->{$shippingField} !== $updates[$shippingField]) {
                    $shippingDetailsChanged = true;
                    $shippingChanges[$shippingField] = [
                        'from' => (string) ($lockedOrder->{$shippingField} ?? ''),
                        'to' => (string) ($updates[$shippingField] ?? ''),
                    ];
                }
            }
            if (! $statusChanged && ! $shippingDetailsChanged) {
                return;
            }

            if ($statusChanged && $validated['status'] === 'completed' && in_array($lockedOrder->payment_method, ['cash', 'cod'], true)) {
                $updates['payment_status'] = 'paid';
                $updates['payment_verified_at'] = now();
            }
            $lockedOrder->update($updates);
            if ($statusChanged) {
                ActivityLog::record('order_status_updated', 'Updated order '.$lockedOrder->order_number.' status from '.$previousStatus.' to '.$lockedOrder->status.'.', $lockedOrder);
                $statusUpdatedOrder = $lockedOrder;
            }
            if ($shippingDetailsChanged) {
                $shippingDescription = collect($shippingChanges)
                    ->map(fn (array $change, string $field): string => $field.' from "'.$change['from'].'" to "'.$change['to'].'"')
                    ->implode('; ');
                ActivityLog::record('shipping_tracking_updated', 'Updated shipping details for order '.$lockedOrder->order_number.': '.$shippingDescription.'.', $lockedOrder);
            }

            if ($statusChanged && $lockedOrder->status === 'completed' && $lockedOrder->user_id !== null) {
                $completedOrder = $lockedOrder;
            }
        }, attempts: 3);

        if ($completedOrder !== null) {
            event(new OrderCompleted(
                (string) Str::uuid(),
                $completedOrder->user_id,
                (int) $completedOrder->getKey(),
                $completedOrder->getAttribute('transaction_id') ?? $completedOrder->order_number,
                now()->toISOString(),
            ));
        }

        if ($statusUpdatedOrder !== null) {
            $statusUpdatedOrder->user?->notify(new OrderActivityNotification(
                'Order status updated',
                'Your order '.$statusUpdatedOrder->order_number.' is now '.str_replace('_', ' ', $statusUpdatedOrder->status).'.',
                route('my-orders.show', $statusUpdatedOrder),
                'status_updated',
                (int) $statusUpdatedOrder->getKey(),
            ));
        }

        if ($request->expectsJson() || $request->ajax()) {
            $order->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Order status updated.',
                'status' => $order->status,
                'statusLabel' => $order->status === 'preparing' ? 'Processing' : ucfirst($order->status),
                'paymentStatus' => $order->payment_status,
                'statusUpdatedAt' => $order->updated_at?->format('M d, Y H:i'),
            ]);
        }

        return back()->with('success', 'Order status updated.');
    }
}
