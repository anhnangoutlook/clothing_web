<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DeliveryException;
use App\Models\Order;
use App\Models\User;
use App\Models\Variant;
use App\Models\WalletTransaction;
use App\Notifications\OrderActivityNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class DeliveryExceptionController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'in:damaged_in_transit,lost_parcel,wrong_item,address_issue,delivery_failed,rescheduled,return_requested'],
            'priority' => ['required', 'in:normal,high,critical'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $exception = DB::transaction(function () use ($order, $validated): DeliveryException {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            abort_if(
                $lockedOrder->deliveryExceptions()->where('reason', $validated['reason'])->whereIn('status', ['open', 'investigating'])->exists(),
                422,
                'An active exception already exists for this reason.',
            );
            $exception = $lockedOrder->deliveryExceptions()->create([
                'reason' => $validated['reason'],
                'priority' => $validated['priority'],
                'description' => $validated['description'] ?? null,
                'status' => 'open',
                'idempotency_key' => 'delivery_exception:'.$lockedOrder->getKey().':'.$validated['reason'],
            ]);

            $lockedOrder->statusHistories()->create([
                'status' => 'delivery_exception',
                'reason' => $validated['reason'],
            ]);

            DB::table('fulfillment_events')->insert([
                'event_id' => (string) Str::uuid(),
                'order_id' => $lockedOrder->getKey(),
                'payload' => json_encode([
                    'event' => 'DeliveryExceptionOpened',
                    'delivery_exception_id' => $exception->getKey(),
                    'reason' => $validated['reason'],
                    'priority' => $validated['priority'],
                ], JSON_THROW_ON_ERROR),
                'dispatched_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            ActivityLog::record(
                'delivery_exception_opened',
                'Opened '.$validated['reason'].' delivery exception for order '.$lockedOrder->order_number.'.',
                $exception,
            );

            return $exception;
        }, attempts: 3);

        Notification::send(
            User::query()->whereIn('role', ['super_admin', 'admin', 'staff'])->get(),
            new OrderActivityNotification(
                'Delivery exception opened',
                'Order '.$order->order_number.' has a '.$validated['reason'].' delivery exception.',
                route('admin.orders.show', $order),
                'delivery_exception',
                (int) $order->getKey(),
            ),
        );

        $this->sendTelegramAlert($order, $validated['reason'], $validated['priority']);

        return back()->with('success', 'Delivery exception opened.');
    }

    public function resolve(Request $request, DeliveryException $deliveryException): RedirectResponse
    {
        $validated = $request->validate([
            'resolution' => ['required', 'in:replacement,restock_after_qc,damaged_writeoff,refund,rejected'],
            'refund_amount' => ['nullable', 'numeric', 'min:0'],
            'replacement_quantity' => ['nullable', 'integer', 'min:1'],
            'replacement_tracking_number' => ['nullable', 'string', 'max:255'],
            'order_item_id' => ['nullable', 'integer'],
            'restocked_quantity' => ['nullable', 'integer', 'min:1'],
            'qc_status' => ['nullable', 'in:passed,failed'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validated['resolution'] === 'restock_after_qc') {
            abort_unless(($validated['qc_status'] ?? null) === 'passed', 422, 'QC must pass before units can be restocked.');
            abort_unless(isset($validated['order_item_id'], $validated['restocked_quantity']), 422, 'Order item and quantity are required for QC restock.');
        }

        DB::transaction(function () use ($deliveryException, $validated, $request): void {
            $lockedException = DeliveryException::query()->lockForUpdate()->findOrFail($deliveryException->getKey());
            abort_unless($lockedException->status !== 'resolved' && $lockedException->status !== 'rejected', 422, 'This delivery exception has already been resolved.');

            $order = Order::query()->lockForUpdate()->findOrFail($lockedException->order_id);
            $actorId = (int) $request->user()->getAuthIdentifier();
            $resolution = $validated['resolution'];
            $resolvedAt = now();

            if ($resolution === 'restock_after_qc') {
                $item = $order->items()->whereKey($validated['order_item_id'])->firstOrFail();
                abort_unless((int) $validated['restocked_quantity'] <= (int) $item->quantity, 422, 'Restocked quantity cannot exceed the delivered quantity.');
                abort_unless($item->variant_id !== null, 422, 'This order item has no inventory variant.');

                $variant = Variant::query()->lockForUpdate()->findOrFail($item->variant_id);
                $variant->increment('stock', (int) $validated['restocked_quantity']);
                $lockedException->restocked_quantity = (int) $validated['restocked_quantity'];
                $lockedException->qc_status = 'passed';
            }

            if ($resolution === 'damaged_writeoff') {
                $lockedException->qc_status = $validated['qc_status'] ?? 'failed';
                abort_unless($lockedException->qc_status === 'failed', 422, 'Damaged write-off requires failed QC.');
            }

            if ($resolution === 'replacement') {
                $quantity = (int) ($validated['replacement_quantity'] ?? 1);
                $lockedException->replacement_quantity = $quantity;
                $lockedException->resolution_status = 'replacement_dispatched';
                $lockedException->replacement_tracking_number = $validated['replacement_tracking_number'] ?? null;
            }

            if ($resolution === 'refund') {
                $amount = round((float) ($validated['refund_amount'] ?? $order->total), 2);
                $lockedException->refund_amount = number_format($amount, 2, '.', '');
                $referenceId = 'delivery_exception:'.$lockedException->getKey();
                $transaction = WalletTransaction::query()->where('reference_id', $referenceId)->first();

                if (! $transaction) {
                    $customer = User::query()->lockForUpdate()->findOrFail($order->user_id);
                    $amountCents = (int) round($amount * 100);
                    $balanceCents = (int) round((float) $customer->wallet_balance * 100);
                    $customer->wallet_balance = number_format(($balanceCents + $amountCents) / 100, 2, '.', '');
                    $customer->save();

                    WalletTransaction::query()->create([
                        'user_id' => $customer->getKey(),
                        'type' => 'credit',
                        'amount' => number_format($amountCents / 100, 2, '.', ''),
                        'description' => 'Delivery exception refund for order '.$order->order_number,
                        'reference_id' => $referenceId,
                        'status' => 'completed',
                        'payment_verified_at' => $resolvedAt,
                    ]);
                }

                $order->update([
                    'status' => 'refunded',
                    'payment_status' => 'refunded',
                ]);
                $lockedException->resolution_status = 'refunded';
            }

            if ($resolution === 'rejected') {
                $lockedException->status = 'rejected';
                $lockedException->resolution_type = 'rejected';
            } else {
                $lockedException->status = 'resolved';
                $lockedException->resolution_type = $resolution;
            }
            $lockedException->resolved_by = $actorId;
            $lockedException->approved_by = $actorId;
            $lockedException->resolved_at = $resolvedAt;
            $lockedException->save();

            $order->statusHistories()->create([
                'status' => $resolution === 'rejected' ? 'delivery_exception_rejected' : 'delivery_exception_resolved',
                'reason' => $lockedException->reason,
            ]);

            DB::table('fulfillment_events')->insert([
                'event_id' => (string) Str::uuid(),
                'order_id' => $order->getKey(),
                'payload' => json_encode([
                    'event' => 'DeliveryExceptionResolved',
                    'delivery_exception_id' => $lockedException->getKey(),
                    'reason' => $lockedException->reason,
                    'resolution' => $resolution,
                    'approved_by' => $actorId,
                ], JSON_THROW_ON_ERROR),
                'dispatched_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            ActivityLog::record(
                'delivery_exception_resolved',
                'Resolved delivery exception '.$lockedException->getKey().' for order '.$order->order_number.' with '.$resolution.'.',
                $lockedException,
            );

            $lockedException->order->user?->notify(new OrderActivityNotification(
                'Delivery exception resolved',
                'Your delivery exception for order '.$order->order_number.' was resolved with '.$resolution.'.',
                route('my-orders.show', $order),
                'delivery_exception',
                (int) $order->getKey(),
            ));
        }, attempts: 3);

        return back()->with('success', 'Delivery exception resolved.');
    }

    private function sendTelegramAlert(Order $order, string $reason, string $priority): void
    {
        if (! config('services.telegram.notify_enabled') || ! in_array($priority, ['high', 'critical'], true)) {
            return;
        }

        $botToken = trim((string) config('services.telegram.bot_token'));
        $chatId = trim((string) config('services.telegram.order_group_chat_id'));
        if ($botToken === '' || $chatId === '') {
            return;
        }

        try {
            Http::asJson()->timeout(5)->post('https://api.telegram.org/bot'.$botToken.'/sendMessage', [
                'chat_id' => $chatId,
                'text' => 'Delivery exception '.$priority.': '.$reason.' - Order '.$order->order_number,
            ]);
        } catch (\Throwable $exception) {
            Log::warning('Could not send Telegram delivery exception alert.', [
                'order_id' => $order->getKey(),
                'reason' => $reason,
                'error_type' => $exception::class,
            ]);
        }
    }
}
