<?php

namespace App\Services;

use App\Exceptions\InsufficientInventory;
use App\Models\InventoryReservation;
use App\Models\Order;
use App\Models\Product;
use App\Models\Variant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class InventoryReservationService
{
    public function reserve(Order $order): void
    {
        Cache::lock('inventory-reservation:'.$order->id, 30)->block(10, function () use ($order): void {
            DB::transaction(function () use ($order): void {
                $lockedOrder = Order::query()->lockForUpdate()->with('items')->findOrFail($order->id);
                if ($lockedOrder->status !== 'pending') {
                    return;
                }

                if ($lockedOrder->inventoryReservations()->count() === $lockedOrder->items->count()) {
                    return;
                }

                $expiresAt = now()->addMinutes(60);
                foreach ($lockedOrder->items as $item) {
                    if (InventoryReservation::query()->where('order_item_id', $item->id)->exists()) {
                        continue;
                    }

                    $product = Product::query()->lockForUpdate()->findOrFail($item->product_id);
                    $variant = $item->variant_id === null
                        ? null
                        : Variant::query()->where('product_id', $product->id)->lockForUpdate()->findOrFail($item->variant_id);

                    if ($product->stock < $item->quantity || ($variant !== null && $variant->stock < $item->quantity)) {
                        throw new InsufficientInventory('A product in this order no longer has enough stock.');
                    }

                    $product->decrement('stock', $item->quantity);
                    if ($variant !== null) {
                        $variant->decrement('stock', $item->quantity);
                    }

                    InventoryReservation::query()->create([
                        'order_id' => $lockedOrder->id,
                        'order_item_id' => $item->id,
                        'product_id' => $product->id,
                        'variant_id' => $variant?->id,
                        'quantity' => $item->quantity,
                        'expires_at' => $expiresAt,
                    ]);
                }

                $lockedOrder->update(['reservation_expires_at' => $expiresAt]);
            });
        });

        $this->catalogCache->invalidate();
    }

    public function __construct(private CatalogCache $catalogCache) {}

    public function release(Order $order, string $finalStatus): void
    {
        Cache::lock('inventory-reservation:'.$order->id, 30)->block(10, function () use ($order, $finalStatus): void {
            DB::transaction(function () use ($order, $finalStatus): void {
                $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);
                if ($lockedOrder->payment_status === 'paid' || $lockedOrder->payment_status === 'refunded') {
                    return;
                }

                $reservations = InventoryReservation::query()
                    ->where('order_id', $lockedOrder->id)
                    ->whereNull('released_at')
                    ->whereNull('committed_at')
                    ->lockForUpdate()
                    ->get();

                foreach ($reservations as $reservation) {
                    $product = Product::query()->lockForUpdate()->find($reservation->product_id);
                    if ($product !== null) {
                        $product->increment('stock', $reservation->quantity);
                    }

                    if ($reservation->variant_id !== null) {
                        $variant = Variant::query()->lockForUpdate()->find($reservation->variant_id);
                        if ($variant !== null) {
                            $variant->increment('stock', $reservation->quantity);
                        }
                    }

                    $reservation->update(['released_at' => now()]);
                }

                $lockedOrder->update([
                    'status' => $finalStatus,
                    'payment_status' => $finalStatus === 'expired' ? 'expired' : 'failed',
                ]);
            });
        });

        $this->catalogCache->invalidate();
    }
}
