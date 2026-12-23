<?php

namespace App\Http\Controllers\Frontend;

use App\Events\CartChanged;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Services\BusinessEventRecorder;
use App\Services\ConsentService;
use App\Services\DeliveryPricing;
use App\Services\ShoppingCart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(ShoppingCart $cart, DeliveryPricing $deliveryPricing): View
    {
        $subtotal = $cart->subtotal();
        [$coupon, $discountAmount] = $this->appliedCoupon($subtotal);
        $settings = StoreSetting::query()->pluck('value', 'key');
        request()->attributes->set('store_settings', $settings);
        $delivery = $deliveryPricing->quote($subtotal, $settings);

        return view('frontend.cart.index', [
            'lines' => $cart->lines(),
            'subtotal' => $subtotal,
            'couponCode' => $coupon?->code,
            'discountAmount' => $discountAmount,
            'total' => $subtotal - $discountAmount + $delivery['deliveryFee'],
            ...$delivery,
        ]);
    }

    public function applyCoupon(Request $request, ShoppingCart $cart, DeliveryPricing $deliveryPricing): JsonResponse
    {
        $validated = $request->validate(['coupon_code' => ['required', 'string', 'max:64']]);
        $subtotal = $cart->subtotal();
        $coupon = Coupon::query()->where('code', strtoupper(trim($validated['coupon_code'])))->first();

        if ($subtotal <= 0 || $coupon === null || ! $coupon->isAvailableFor($subtotal)) {
            throw ValidationException::withMessages([
                'coupon_code' => 'This coupon is invalid, expired, fully redeemed, or does not meet the minimum order amount.',
            ]);
        }

        session(['coupon_code' => $coupon->code]);

        return response()->json(['success' => true, 'message' => 'Coupon applied.'] + $this->cartPayload($cart, $deliveryPricing));
    }

    public function removeCoupon(ShoppingCart $cart, DeliveryPricing $deliveryPricing): JsonResponse
    {
        session()->forget('coupon_code');

        return response()->json(['success' => true, 'message' => 'Coupon removed.'] + $this->cartPayload($cart, $deliveryPricing));
    }

    public function add(
        Request $request,
        Product $product,
        ShoppingCart $cart,
        DeliveryPricing $deliveryPricing,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): JsonResponse|RedirectResponse {
        $validated = $request->validate([
            'variant_id' => ['nullable', 'integer'],
            'size' => ['nullable', 'string', 'max:20'],
            'color' => ['nullable', 'string', 'max:40'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);
        $variant = isset($validated['variant_id'])
            ? $product->variants()->whereKey($validated['variant_id'])->firstOrFail()
            : null;
        if ($variant && (
            (isset($validated['size']) && $validated['size'] !== $variant->size)
            || (isset($validated['color']) && $validated['color'] !== $variant->color)
        )) {
            abort(422, 'The selected size and color do not match the product variant.');
        }
        $quantity = (int) ($validated['quantity'] ?? 1);
        $cart->add($product, $variant, $quantity);
        $events->record($request, 'CartChanged', 'product', $product->getKey(), 'web', ['action' => 'add']);
        if ($consentService->allows($request, 'analytics', 'web')) {
            event(new CartChanged(
                (string) Str::uuid(),
                auth()->id(),
                'cart.add',
                $product->id,
                $quantity,
                now()->toISOString(),
                $request->session()->getId(),
            ));
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Added to cart.'] + $this->cartPayload($cart, $deliveryPricing));
        }

        return back()->with('success', 'Added to cart successfully!');
    }

    public function update(
        Request $request,
        ShoppingCart $cart,
        DeliveryPricing $deliveryPricing,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): JsonResponse|RedirectResponse {
        $validated = $request->validate(['key' => ['required', 'string'], 'quantity' => ['required', 'integer', 'min:0', 'max:20']]);
        $quantity = (int) $validated['quantity'];
        if ($quantity === 0) {
            $cart->remove($validated['key']);
        } else {
            $cart->setQuantity($validated['key'], $quantity);
        }
        $productId = (int) explode(':', $validated['key'])[0];
        $events->record($request, 'CartChanged', 'product', $productId, 'web', ['action' => $quantity === 0 ? 'remove' : 'set']);
        if ($consentService->allows($request, 'analytics', 'web')) {
            event(new CartChanged(
                (string) Str::uuid(),
                auth()->id(),
                $quantity === 0 ? 'cart.remove' : 'cart.set',
                $productId,
                $quantity,
                now()->toISOString(),
                $request->session()->getId(),
            ));
        }

        if ($request->expectsJson() || $request->ajax()) {
            $message = $quantity === 0 ? 'Item removed from cart.' : 'Cart updated.';

            return response()->json(['success' => true, 'message' => $message] + $this->cartPayload($cart, $deliveryPricing));
        }

        return back()->with('success', $quantity === 0 ? 'Item removed from cart.' : 'Cart updated.');
    }

    public function remove(
        Request $request,
        ShoppingCart $cart,
        DeliveryPricing $deliveryPricing,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): JsonResponse|RedirectResponse {
        $validated = $request->validate(['key' => ['required', 'string']]);
        $cart->remove($validated['key']);
        $productId = (int) explode(':', $validated['key'])[0];
        $events->record($request, 'CartChanged', 'product', $productId, 'web', ['action' => 'remove']);
        if ($consentService->allows($request, 'analytics', 'web')) {
            event(new CartChanged(
                (string) Str::uuid(),
                auth()->id(),
                'cart.remove',
                $productId,
                0,
                now()->toISOString(),
                $request->session()->getId(),
            ));
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Item removed from cart.'] + $this->cartPayload($cart, $deliveryPricing));
        }

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear(Request $request, ShoppingCart $cart, DeliveryPricing $deliveryPricing): JsonResponse|RedirectResponse
    {
        $cart->clear();
        session()->forget('coupon_code');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Cart cleared.'] + $this->cartPayload($cart, $deliveryPricing));
        }

        return back()->with('success', 'Cart cleared.');
    }

    private function cartPayload(ShoppingCart $cart, DeliveryPricing $deliveryPricing): array
    {
        $lines = $cart->lines();
        $subtotal = $cart->subtotal();
        [$coupon, $discountAmount] = $this->appliedCoupon($subtotal);

        return [
            'cartCount' => array_sum(array_map('intval', session('cart', []))),
            'subtotal' => $subtotal,
            'couponCode' => $coupon?->code,
            'discountAmount' => $discountAmount,
            ...$deliveryPricing->quote($subtotal),
            'lines' => array_map(fn (array $line): array => [
                'key' => $line['key'],
                'quantity' => $line['quantity'],
                'total' => $line['total'],
            ], $lines),
        ];
    }

    private function appliedCoupon(float $subtotal): array
    {
        $code = session('coupon_code');
        if (! is_string($code) || $code === '') {
            return [null, 0.0];
        }

        $coupon = Coupon::query()->where('code', $code)->first();
        if ($coupon === null || ! $coupon->isAvailableFor($subtotal)) {
            session()->forget('coupon_code');

            return [null, 0.0];
        }

        return [$coupon, $coupon->discountFor($subtotal)];
    }
}
