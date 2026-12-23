<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\RefundRequest;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Notifications\OrderActivityNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RefundRequestController extends Controller
{
    public function index(Request $request): View
    {
        $refundRequests = RefundRequest::query()
            ->with(['order', 'user'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('backend.refunds.index', compact('refundRequests'));
    }

    public function approve(Request $request, RefundRequest $refundRequest): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($refundRequest, $validated): void {
            $lockedRefundRequest = RefundRequest::query()->lockForUpdate()->findOrFail($refundRequest->getKey());
            abort_unless($lockedRefundRequest->status === 'pending', 422, 'Only pending problem reports can be approved.');

            $order = Order::query()->whereKey($lockedRefundRequest->order_id)->lockForUpdate()->firstOrFail();
            abort_unless($order->user_id === $lockedRefundRequest->user_id, 422, 'The problem report does not match the order customer.');
            $resolvedAt = now();

            if ($lockedRefundRequest->solution_type === 'wallet_refund') {
                $walletOwner = User::query()->whereKey($lockedRefundRequest->user_id)->lockForUpdate()->firstOrFail();
                $balanceCents = (int) round((float) $walletOwner->wallet_balance * 100);
                $amountCents = (int) round((float) $lockedRefundRequest->refund_amount * 100);
                $walletOwner->wallet_balance = number_format(($balanceCents + $amountCents) / 100, 2, '.', '');
                $walletOwner->save();

                WalletTransaction::query()->create([
                    'user_id' => $walletOwner->getKey(),
                    'type' => 'credit',
                    'amount' => number_format($amountCents / 100, 2, '.', ''),
                    'description' => 'Refund for order '.$order->order_number,
                    'reference_id' => 'refund_request:'.$lockedRefundRequest->getKey(),
                    'status' => 'completed',
                    'payment_verified_at' => $resolvedAt,
                ]);
            }

            $orderUpdates = [
                'status' => $lockedRefundRequest->solution_type === 'replacement' ? 'cancelled' : 'refunded',
            ];
            if ($lockedRefundRequest->solution_type !== 'replacement') {
                $orderUpdates['payment_status'] = 'refunded';
            }
            $order->update($orderUpdates);

            $lockedRefundRequest->update([
                'status' => 'completed',
                'admin_note' => $validated['admin_note'] ?? null,
                'resolved_at' => $resolvedAt,
                'idempotency_key' => 'refund_request:'.$lockedRefundRequest->getKey(),
            ]);

            ActivityLog::record(
                'refund_resolved',
                'Approved refund request for order '.$order->order_number.' ($'.number_format((float) $lockedRefundRequest->refund_amount, 2).').',
                $lockedRefundRequest,
            );
        }, attempts: 3);

        $refundRequest->load(['order', 'user']);
        $message = $refundRequest->solution_type === 'wallet_refund'
            ? 'A wallet refund of $'.number_format((float) $refundRequest->refund_amount, 2).' was credited for order '.$refundRequest->order->order_number.'.'
            : 'Your '.$refundRequest->solution_type.' request for order '.$refundRequest->order->order_number.' was approved.';
        $refundRequest->user?->notify(new OrderActivityNotification(
            'Refund request approved',
            $message,
            route('my-orders.show', $refundRequest->order),
            'refund_resolved',
            (int) $refundRequest->order_id,
        ));

        return back()->with('success', 'Problem report approved and resolved.');
    }

    public function reject(Request $request, RefundRequest $refundRequest): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($refundRequest, $validated): void {
            $lockedRefundRequest = RefundRequest::query()->lockForUpdate()->findOrFail($refundRequest->getKey());
            abort_unless($lockedRefundRequest->status === 'pending', 422, 'Only pending problem reports can be rejected.');

            $lockedRefundRequest->update([
                'status' => 'rejected',
                'admin_note' => $validated['admin_note'],
            ]);

            ActivityLog::record('refund_rejected', 'Rejected refund request for order '.$lockedRefundRequest->order_id.'.', $lockedRefundRequest);
        }, attempts: 3);

        $refundRequest->load(['order', 'user']);
        $refundRequest->user?->notify(new OrderActivityNotification(
            'Refund request rejected',
            'Your problem report for order '.$refundRequest->order->order_number.' was rejected.',
            route('my-orders.show', $refundRequest->order),
            'refund_resolved',
            (int) $refundRequest->order_id,
        ));

        return back()->with('success', 'Problem report rejected.');
    }
}
