<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\Variant;
use App\Services\CatalogCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CashierPosController extends Controller
{
    public function index(Request $request): View
    {
        $lookup = $request->string('lookup')->toString();

        return view('backend.cashier.index', [
            'products' => Product::with('variants')->where('stock', '>', 0)->orderBy('name')->get(),
            'orders' => Order::with('items')->whereIn('status', ['pending', 'preparing'])->latest()->take(10)->get(),
            'lookup' => $lookup,
            'lookupOrder' => $lookup !== '' ? Order::with('items')->where('order_number', $lookup)->first() : null,
            'receiptOrder' => $request->filled('receipt') ? Order::with('items')->where('order_number', $request->string('receipt')->toString())->first() : null,
        ]);
    }

    public function checkout(Request $request, CatalogCache $cache): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:cash,online'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,product_id'],
            'items.*.variant_id' => ['nullable', 'exists:variants,variant_id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        $order = DB::transaction(function () use ($validated): Order {
            $order = Order::create([
                'user_id' => null,
                'order_number' => 'POS-'.Str::upper(Str::random(8)),
                'status' => $validated['payment_method'] === 'cash' ? 'completed' : 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_method'] === 'cash' ? 'paid' : 'pending',
                'subtotal' => 0,
                'tax' => 0,
                'delivery_fee' => 0,
                'total' => 0,
                'total_amount' => 0,
                'order_type' => 'pos',
                'shipping_name' => 'Walk-in customer',
            ]);
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $product = Product::query()->lockForUpdate()->findOrFail($item['product_id']);
                $variant = ! empty($item['variant_id']) ? Variant::query()->lockForUpdate()->findOrFail($item['variant_id']) : null;
                abort_if($variant && $variant->product_id !== $product->id, 422, 'Invalid product variant.');
                abort_if(! $variant && $product->variants()->exists(), 422, 'Choose a size and color for '.$product->name.'.');
                $available = $variant ? min((int) $variant->stock, $product->stock) : $product->stock;
                abort_if($available < $item['quantity'], 422, 'Insufficient stock for '.$product->name.'.');
                $price = max(0, (float) ($variant?->price ?? $product->effectivePrice()));
                $subtotal += $price * $item['quantity'];
                if ($variant) {
                    $variant->decrement('stock', $item['quantity']);
                    $product->decrement('stock', $item['quantity']);
                } else {
                    $product->decrement('stock', $item['quantity']);
                }
                $order->items()->create([
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'product_name' => $product->name,
                    'size' => $variant?->size,
                    'color' => $variant?->color,
                    'quantity' => $item['quantity'],
                    'unit_price' => $price,
                    'unit_cost' => $product->cost_price,
                ]);
            }
            $order->update(['subtotal' => $subtotal, 'total' => $subtotal, 'total_amount' => $subtotal]);

            return $order;
        });
        $cache->invalidate();
        ActivityLog::record('pos_sale', 'Recorded POS sale for order '.$order->order_number.'.', $order);

        return to_route('cashier.index', ['receipt' => $order->order_number])->with('success', 'Sale recorded: '.$order->order_number);
    }

    public function exchange(Request $request, CatalogCache $cache): RedirectResponse
    {
        $validated = $request->validate(['order_number' => ['required', 'exists:orders,order_number']]);
        $order = Order::where('order_number', $validated['order_number'])->firstOrFail();
        abort_unless($order->payment_status === 'paid', 422, 'Only paid orders can be refunded or exchanged.');
        abort_if($order->status === 'refunded', 422, 'This order has already been refunded.');
        DB::transaction(function () use ($order): void {
            $order->load('items');
            foreach ($order->items as $item) {
                if ($item->variant_id && $item->product_id) {
                    Variant::whereKey($item->variant_id)->increment('stock', $item->quantity);
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                } elseif ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }
            $order->update(['status' => 'refunded']);
        });
        $cache->invalidate();
        ActivityLog::record('pos_refund_exchange', 'Processed refund or exchange for order '.$order->order_number.'.', $order);

        return to_route('cashier.index')->with('success', 'Order marked for refund or exchange.');
    }
}
