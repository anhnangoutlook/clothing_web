<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\Variant;
use App\Notifications\OrderActivityNotification;
use App\Services\CreatorRewardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderReturnController extends Controller
{
    public function index(): View
    {
        $returns = OrderReturn::query()
            ->with(['order.items', 'user'])
            ->latest()
            ->paginate(20);

        return view('backend.returns.index', compact('returns'));
    }

    public function updateStatus(
        Request $request,
        OrderReturn $orderReturn,
        CreatorRewardService $creatorRewardService,
    ): JsonResponse|RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,refunded'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $statusChanged = false;
        DB::transaction(function () use ($orderReturn, $validated, &$statusChanged): void {
            $lockedReturn = OrderReturn::query()->lockForUpdate()->findOrFail($orderReturn->getKey());

            if ($lockedReturn->status === $validated['status']) {
                return;
            }

            $previousStatus = $lockedReturn->status;
            if ($lockedReturn->status === 'pending' && $validated['status'] === 'approved') {
                $items = $lockedReturn->order()
                    ->with(['items' => fn ($query) => $query->orderBy('product_id')->orderBy('variant_id')])
                    ->firstOrFail()
                    ->items;

                foreach ($items as $item) {
                    $product = Product::query()->where('product_id', $item->product_id)->lockForUpdate()->first();
                    if ($product === null) {
                        continue;
                    }

                    $product->stock = $product->stock + $item->quantity;
                    $product->save();

                    if ($item->variant_id !== null) {
                        $variant = Variant::query()
                            ->where('product_id', $product->getKey())
                            ->where('variant_id', $item->variant_id)
                            ->lockForUpdate()
                            ->first();

                        if ($variant !== null) {
                            $variant->increment('stock', $item->quantity);
                        }
                    }
                }
            } elseif (! ($lockedReturn->status === 'pending' && $validated['status'] === 'rejected')
                && ! ($lockedReturn->status === 'approved' && $validated['status'] === 'refunded')) {
                abort(422, 'This return request cannot move to the selected status.');
            }

            $lockedReturn->update([
                'status' => $validated['status'],
                'admin_note' => $validated['admin_note'] ?? null,
            ]);
            $statusChanged = true;

            if ($validated['status'] === 'refunded') {
                $lockedReturn->order()->update(['payment_status' => 'refunded']);
            }

            ActivityLog::record('return_status_updated', 'Updated return request for order '.$lockedReturn->order_id.' from '.$previousStatus.' to '.$lockedReturn->status.'.', $lockedReturn);
        });

        $orderReturn->refresh()->loadMissing('order.user');
        if ($statusChanged && $orderReturn->order !== null) {
            $creatorRewardService->refreshForOrder($orderReturn->order);
        }
        if ($statusChanged && $orderReturn->order?->user !== null) {
            $orderReturn->order->user->notify(new OrderActivityNotification(
                'Return request updated',
                'Your return request for order '.$orderReturn->order->order_number.' is now '.str_replace('_', ' ', $orderReturn->status).'.',
                route('my-orders.show', $orderReturn->order),
                'return_updated',
                (int) $orderReturn->order_id,
            ));
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Return request updated.',
                'status' => $orderReturn->status,
                'statusLabel' => ucfirst($orderReturn->status),
                'nextStatuses' => $orderReturn->status === 'approved' ? ['refunded'] : [],
                'paymentStatus' => $orderReturn->order()->value('payment_status'),
            ]);
        }

        return back()->with('success', 'Return request updated.');
    }
}
