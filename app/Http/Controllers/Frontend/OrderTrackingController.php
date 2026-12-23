<?php

namespace App\Http\Controllers\Frontend;

use App\Events\OrderCompleted;
use App\Events\ReturnRequested;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\RefundRequest;
use App\Models\User;
use App\Notifications\OrderActivityNotification;
use App\Services\BusinessEventRecorder;
use App\Services\ConsentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $reviewedProductIds = DB::table('reviews')
            ->where('user_id', auth()->id())
            ->pluck('product_id')
            ->unique()
            ->all();
        $orders = auth()->user()->orders()->with(['items', 'orderReturns', 'refundRequests'])
            ->when($status === 'to-pay', fn ($query) => $query->where(function ($builder): void {
                $builder->where('status', 'pending')
                    ->orWhereIn('payment_status', ['pending', 'unpaid']);
            }))
            ->when($status === 'to-ship', fn ($query) => $query->whereIn('status', ['paid', 'preparing']))
            ->when($status === 'to-receive', fn ($query) => $query->where('status', 'shipped'))
            ->when($status === 'refunds', fn ($query) => $query->where(function ($builder): void {
                $builder->whereIn('status', ['cancelled', 'refunded'])
                    ->orWhere('payment_status', 'refunded')
                    ->orWhereHas('orderReturns')
                    ->orWhereHas('refundRequests');
            }))
            ->when($status === 'to-review', function ($query) use ($reviewedProductIds): void {
                $query->where('status', 'completed');
                if ($reviewedProductIds !== []) {
                    $query->whereHas('items', fn ($itemQuery) => $itemQuery->whereNotIn('product_id', $reviewedProductIds));
                } else {
                    $query->whereHas('items');
                }
            })
            ->when($request->filled('search'), fn ($query) => $query->where('order_number', 'like', '%'.$request->string('search')->toString().'%'))
            ->latest()->paginate(10)->withQueryString();

        return view('frontend.profile.orders', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 404);
        $order->load(['items', 'statusHistories', 'orderReturns', 'refundRequests' => fn ($query) => $query->latest()]);

        return view('frontend.profile.order-detail', compact('order'));
    }

    public function invoice(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 404);
        $order->load(['items', 'user']);

        return view('shared.invoice', compact('order'));
    }

    public function markReceived(
        Request $request,
        Order $order,
        BusinessEventRecorder $events,
    ): RedirectResponse {
        abort_unless($order->user_id === auth()->id(), 403);

        $completionTimestampColumn = Schema::hasColumn('orders', 'delivered_at') ? 'delivered_at' : 'completed_at';
        $completedOrder = DB::transaction(function () use ($order, $completionTimestampColumn): ?Order {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            abort_unless($lockedOrder->user_id === auth()->id(), 403);

            if ($lockedOrder->status !== 'shipped') {
                return null;
            }

            $lockedOrder->status = 'completed';
            if ($lockedOrder->payment_method === 'cod') {
                $lockedOrder->payment_status = 'paid';
            }
            $lockedOrder->setAttribute($completionTimestampColumn, now());
            $lockedOrder->save();

            return $lockedOrder;
        });

        if ($completedOrder === null) {
            return back()->with('error', 'Only shipped orders can be marked as received.');
        }

        event(new OrderCompleted(
            (string) Str::uuid(),
            (int) $completedOrder->user_id,
            (int) $completedOrder->getKey(),
            $completedOrder->getAttribute('transaction_id') ?? $completedOrder->order_number,
            now()->toISOString(),
        ));
        $events->record($request, 'OrderCompleted', 'order', $completedOrder->getKey(), 'web');

        Notification::send(
            User::query()->whereIn('role', ['super_admin', 'admin'])->get(),
            new OrderActivityNotification(
                'Order marked as received',
                'The customer marked order '.$completedOrder->order_number.' as received.',
                route('admin.orders.show', $completedOrder),
                'order_received',
                (int) $completedOrder->getKey(),
            ),
        );

        return to_route('account.orders', ['status' => 'to-review'])
            ->with('success', 'Order marked as received! You can now review your items.');
    }

    public function requestReturn(
        Request $request,
        Order $order,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): RedirectResponse {
        abort_unless($order->user_id === $request->user()->getAuthIdentifier(), 404);
        $validated = $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $orderReturn = DB::transaction(function () use ($request, $order, $validated): OrderReturn {
            $lockedOrder = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();
            abort_unless($lockedOrder->user_id === $request->user()->getAuthIdentifier(), 404);
            abort_unless($lockedOrder->status === 'completed', 422, 'Only completed orders can be returned.');

            if ($lockedOrder->orderReturns()->exists()) {
                throw ValidationException::withMessages(['reason' => 'A return request has already been submitted for this order.']);
            }

            return $lockedOrder->orderReturns()->create([
                'user_id' => $request->user()->getAuthIdentifier(),
                'reason' => $validated['reason'],
                'status' => 'pending',
            ]);
        });

        event(new ReturnRequested(
            (string) Str::uuid(),
            (int) $request->user()->getAuthIdentifier(),
            (int) $order->getKey(),
            now()->toISOString(),
            $consentService->allows($request, 'analytics', 'web')
                ? $request->session()->getId()
                : null,
        ));
        $events->record($request, 'ReturnRequested', 'order', $order->getKey(), 'web');

        Notification::send(
            User::query()->whereIn('role', ['super_admin', 'admin'])->get(),
            new OrderActivityNotification(
                'Return request submitted',
                'A customer submitted a return request for order '.$order->order_number.'.',
                route('admin.returns.index'),
                'return_requested',
                (int) $order->getKey(),
            ),
        );

        return back()->with('success', 'Your return or refund request has been submitted.');
    }

    public function requestRefund(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->getAuthIdentifier(), 404);
        $validated = $request->validate([
            'reason' => ['required', 'in:damaged,wrong_item,wrong_size,missing_item,lost,delivery_failed,address_issue,other'],
            'solution_type' => ['required', 'in:wallet_refund,bank_refund,replacement'],
            'description' => ['nullable', 'string', 'max:2000'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $refundRequest = DB::transaction(function () use ($request, $order, $validated): RefundRequest {
            $lockedOrder = Order::query()->whereKey($order->getKey())->lockForUpdate()->firstOrFail();
            abort_unless($lockedOrder->user_id === $request->user()->getAuthIdentifier(), 404);
            abort_unless(in_array($lockedOrder->status, ['shipped', 'completed'], true), 422, 'Problem reports are available for shipped or completed orders.');

            if ($lockedOrder->refundRequests()->whereIn('status', ['pending', 'approved'])->exists()) {
                throw ValidationException::withMessages([
                    'reason' => 'An active problem report already exists for this order.',
                ]);
            }

            $proofImage = $request->file('proof_image')?->store('refunds', 'public');
            if ($request->hasFile('proof_image') && ! is_string($proofImage)) {
                abort(500, 'The proof image could not be stored.');
            }

            $refundRequest = $lockedOrder->refundRequests()->create([
                'user_id' => $request->user()->getAuthIdentifier(),
                'reason' => $validated['reason'],
                'solution_type' => $validated['solution_type'],
                'description' => $validated['description'] ?? null,
                'proof_image' => $proofImage,
                'refund_amount' => number_format((float) ($lockedOrder->total ?? $lockedOrder->total_amount), 2, '.', ''),
                'status' => 'pending',
                'idempotency_key' => 'refund_request:'.$lockedOrder->getKey().':'.$validated['reason'],
            ]);

            $reasonMap = [
                'damaged' => 'damaged_in_transit',
                'wrong_item' => 'wrong_item',
                'wrong_size' => 'wrong_item',
                'missing_item' => 'wrong_item',
                'lost' => 'lost_parcel',
                'delivery_failed' => 'delivery_failed',
                'address_issue' => 'address_issue',
                'other' => 'delivery_failed',
            ];
            $exceptionReason = $reasonMap[$validated['reason']];
            $lockedOrder->deliveryExceptions()->create([
                'refund_request_id' => $refundRequest->getKey(),
                'reason' => $exceptionReason,
                'priority' => in_array($validated['reason'], ['lost', 'delivery_failed'], true) ? 'high' : 'normal',
                'description' => $validated['description'] ?? null,
                'status' => 'open',
                'idempotency_key' => 'delivery_exception:'.$lockedOrder->getKey().':'.$exceptionReason,
            ]);
            $lockedOrder->statusHistories()->create([
                'status' => 'delivery_exception',
                'reason' => $exceptionReason,
            ]);
            DB::table('fulfillment_events')->insert([
                'event_id' => (string) Str::uuid(),
                'order_id' => $lockedOrder->getKey(),
                'payload' => json_encode([
                    'event' => 'DeliveryExceptionOpened',
                    'refund_request_id' => $refundRequest->getKey(),
                    'reason' => $exceptionReason,
                ], JSON_THROW_ON_ERROR),
                'dispatched_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $refundRequest;
        });

        Notification::send(
            User::query()->whereIn('role', ['super_admin', 'admin'])->get(),
            new OrderActivityNotification(
                'New problem report',
                'A customer submitted a '.$refundRequest->reason.' report for order '.$order->order_number.'.',
                route('admin.orders.show', $order),
                'refund_requested',
                (int) $order->getKey(),
            ),
        );

        return to_route('my-orders.show', $order)->with('success', 'Your problem report has been submitted for review.');
    }
}
