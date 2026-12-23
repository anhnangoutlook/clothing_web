<?php

namespace App\Services;

use App\Models\CreatorReward;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CreatorRewardService
{
    public function refreshForOrder(Order $order): void
    {
        $reward = CreatorReward::query()
            ->where('order_id', $order->getKey())
            ->first();

        if ($reward === null || $reward->status === 'reversed') {
            return;
        }

        if ($this->isReversedOrder($order)) {
            $reward->forceFill([
                'status' => 'reversed',
                'reversed_at' => now(),
                'reason' => 'Refunded, returned, cancelled, or invalid order.',
            ])->save();
            $reward->attribution()->update(['status' => 'invalid']);

            return;
        }

        if ($order->status === 'completed' && $order->payment_status === 'paid') {
            $reward->attribution()->update(['status' => 'converted']);
        }

        if ($this->hasOpenReturnOrRefund($order)) {
            if ($reward->status === 'eligible') {
                $reward->update([
                    'status' => 'held',
                    'reason' => 'Awaiting the outcome of an open return or refund request.',
                ]);
            }

            return;
        }

        if ($reward->eligible_at === null && $order->status === 'completed' && $order->payment_status === 'paid') {
            $holdDays = (int) $reward->attribution()->with('campaign')->first()?->campaign?->hold_days;
            $reward->forceFill([
                'eligible_at' => ($order->completed_at ?? now())->copy()->addDays(max(0, $holdDays)),
            ])->save();
        }
    }

    public function releaseDue(): int
    {
        $releasedCount = 0;
        CreatorReward::query()
            ->where('status', 'held')
            ->whereNotNull('eligible_at')
            ->where('eligible_at', '<=', now())
            ->orderBy('id')
            ->chunkById(100, function ($rewards) use (&$releasedCount): void {
                foreach ($rewards as $reward) {
                    DB::transaction(function () use ($reward, &$releasedCount): void {
                        $lockedReward = CreatorReward::query()->lockForUpdate()->findOrFail($reward->getKey());
                        if ($lockedReward->status !== 'held' || $lockedReward->eligible_at?->isFuture()) {
                            return;
                        }

                        $order = Order::query()->findOrFail($lockedReward->order_id);
                        if ($this->isReversedOrder($order)) {
                            $lockedReward->forceFill([
                                'status' => 'reversed',
                                'reversed_at' => now(),
                                'reason' => 'Refunded, returned, cancelled, or invalid order.',
                            ])->save();
                            $lockedReward->attribution()->update(['status' => 'invalid']);

                            return;
                        }

                        if ($this->hasOpenReturnOrRefund($order)) {
                            return;
                        }

                        if ($order->status === 'completed' && $order->payment_status === 'paid') {
                            $lockedReward->forceFill([
                                'status' => 'eligible',
                                'released_at' => now(),
                            ])->save();
                            $releasedCount++;
                        }
                    });
                }
            });

        return $releasedCount;
    }

    private function isReversedOrder(Order $order): bool
    {
        if (in_array($order->status, ['cancelled', 'refunded'], true) || $order->payment_status === 'refunded') {
            return true;
        }

        return $order->returnRequests()->where('status', 'accepted')->exists()
            || $order->orderReturns()->where('status', 'refunded')->exists()
            || $order->refundRequests()
                ->where('status', 'completed')
                ->where('solution_type', '!=', 'replacement')
                ->exists();
    }

    private function hasOpenReturnOrRefund(Order $order): bool
    {
        return $order->orderReturns()->whereIn('status', ['pending', 'approved'])->exists()
            || $order->returnRequests()->where('status', 'pending')->exists()
            || $order->refundRequests()->where('status', 'pending')->exists();
    }
}
