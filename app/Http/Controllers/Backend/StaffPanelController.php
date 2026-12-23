<?php

namespace App\Http\Controllers\Backend;

use App\Events\OrderCompleted;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Variant;
use App\Notifications\OrderActivityNotification;
use App\Services\CatalogCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StaffPanelController extends Controller
{
    public function index(): View
    {
        return view('backend.staff_panel.index', [
            'products' => Product::with('variants')->orderBy('name')->paginate(12),
            'orders' => Order::with('items')->whereIn('status', ['preparing', 'pending'])->latest()->get(),
            'lowStock' => Product::where('stock', '<=', 5)->count(),
        ]);
    }

    public function adjustStock(Request $request, Product $product, CatalogCache $cache): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:500'], 'variant_id' => ['nullable', 'exists:variants,variant_id'], 'direction' => ['required', 'in:add,remove']]);
        $variant = isset($validated['variant_id']) ? Variant::where('product_id', $product->id)->findOrFail($validated['variant_id']) : null;
        $stockItem = $variant ?? $product;
        $previousStock = (int) $stockItem->stock;
        if ($validated['direction'] === 'remove') {
            abort_if($stockItem->stock < $validated['quantity'], 422, 'Stock cannot be adjusted below zero.');
            $stockItem->decrement('stock', $validated['quantity']);
        } else {
            $stockItem->increment('stock', $validated['quantity']);
        }
        if ($variant) {
            $product->update(['stock' => $product->variants()->sum('stock')]);
        }
        $cache->invalidate();
        ActivityLog::record(
            'product_updated',
            'Adjusted stock for '.$product->name.($variant ? ' ('.$variant->size.' / '.$variant->color.')' : '').' from '.$previousStock.' to '.$stockItem->fresh()->stock.'.',
            $product,
        );

        return back()->with('success', 'Stock adjusted.');
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', 'in:preparing,completed']]);
        $previousStatus = $order->status;
        $wasCompleted = $order->status === 'completed';
        if ($validated['status'] === 'completed') {
            abort_unless($order->payment_status === 'paid' || in_array($order->payment_method, ['cash', 'cod'], true), 422, 'Only paid orders or cash-on-delivery orders can be completed.');
        }
        $order->update($validated);
        if ($order->wasChanged('status')) {
            ActivityLog::record('order_status_updated', 'Updated order '.$order->order_number.' status from '.$previousStatus.' to '.$order->status.'.', $order);
        }
        if ($order->wasChanged('status') && $order->user_id !== null) {
            $order->user?->notify(new OrderActivityNotification(
                'Order status updated',
                'Your order '.$order->order_number.' is now '.str_replace('_', ' ', $order->status).'.',
                route('my-orders.show', $order),
                'status_updated',
                (int) $order->getKey(),
            ));
        }
        if (! $wasCompleted && $order->status === 'completed' && $order->user_id !== null) {
            event(new OrderCompleted(
                (string) Str::uuid(),
                $order->user_id,
                $order->id,
                $order->transaction_id ?? $order->order_number,
                now()->toISOString(),
            ));
        }

        return back()->with('success', 'Order status updated.');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate(['current_password' => ['required', 'current_password'], 'password' => ['required', 'confirmed', 'min:8']]);
        auth()->user()->update(['password' => $validated['password']]);

        return back()->with('success', 'Password changed.');
    }
}
