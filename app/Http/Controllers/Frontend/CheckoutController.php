<?php

namespace App\Http\Controllers\Frontend;

use App\Events\OrderFulfillmentRequested;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessOrderSaga;
use App\Models\ActivityLog;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use App\Models\Variant;
use App\Models\WalletTransaction;
use App\Notifications\OrderActivityNotification;
use App\Services\BakongKhqrService;
use App\Services\DeliveryPricing;
use App\Services\GrowthExperimentAssigner;
use App\Services\PaymentIntentNotFound;
use App\Services\PaymentServiceClient;
use App\Services\PaymentServiceUnavailable;
use App\Services\ReferralTrackingService;
use App\Services\ShoppingCart;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function payment(Request $request, ShoppingCart $cart, DeliveryPricing $deliveryPricing): View|RedirectResponse
    {
        $checkout = $this->checkoutSummary($cart, $deliveryPricing);
        if ($checkout['lines'] === []) {
            return to_route('cart.index')->with('error', 'Your cart is empty.');
        }

        $addresses = $request->user()->addresses()
            ->orderByDesc('is_default')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();
        $selectedAddress = $addresses->firstWhere('id', (int) old('user_address_id'))
            ?? $addresses->firstWhere('is_default', true)
            ?? $addresses->first();
        $walletBalance = (float) $request->user()->wallet_balance;
        $walletCanPay = $walletBalance >= round($checkout['total'], 2);
        $khqrLimitReached = app(BakongKhqrService::class)->isDailyLimitReached();

        return view('frontend.checkout.payment', [
            ...$checkout,
            'addresses' => $addresses,
            'selectedAddress' => $selectedAddress,
            'walletBalance' => $walletBalance,
            'walletCanPay' => $walletCanPay,
            'khqrLimitReached' => $khqrLimitReached,
            'transactionId' => (string) Str::uuid(),
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    public function generateKhqr(
        Request $request,
        ShoppingCart $cart,
        BakongKhqrService $bakong,
        PaymentServiceClient $paymentService,
        DeliveryPricing $deliveryPricing,
    ): JsonResponse {
        $validated = $request->validate([
            'transaction_id' => ['required', 'uuid'],
        ]);
        $checkout = $this->checkoutSummary($cart, $deliveryPricing);
        abort_if($checkout['lines'] === [], 422, 'Your cart is empty.');

        $currency = session('currency', 'USD');
        abort_unless(in_array($currency, ['USD', 'KHR'], true), 422, 'The checkout currency is not supported.');
        $amount = $currency === 'KHR'
            ? round($checkout['total'] * $checkout['exchangeRate'])
            : $checkout['total'];
        $paymentIntentId = null;
        if ($paymentService->enabled()) {
            $billNumber = Str::upper(substr(str_replace('-', '', $validated['transaction_id']), 0, 16));
            $amountMinor = $currency === 'KHR'
                ? (int) round($amount)
                : (int) round($amount * 100);

            try {
                $intent = $paymentService->createKhqrIntent(
                    $validated['transaction_id'],
                    $amountMinor,
                    $currency,
                    $billNumber,
                    $request->header('X-Correlation-ID'),
                );
            } catch (PaymentServiceUnavailable $exception) {
                report($exception);

                return response()->json([
                    'success' => false,
                    'message' => 'Payment service is temporarily unavailable. Retry with this transaction.',
                ], 503);
            }

            $paymentIntentId = $intent['payment_intent_id'];
            $qr = ['qr' => $intent['qr'], 'md5' => $intent['md5']];
        } else {
            $billNumber = Str::upper(Str::random(16));
            $qr = $bakong->generateIndividualKhqr($amount, $currency, $billNumber);
        }
        $expiresAt = now()->addMinutes(5)->timestamp;

        session()->forget('verified_khqr_md5');
        session(['khqr_checkout' => [
            ...$qr,
            'amount' => $amount,
            'currency' => $currency,
            'payment_intent_id' => $paymentIntentId,
            'total_usd' => $checkout['total'],
            'transaction_id' => $validated['transaction_id'],
            'user_id' => (int) $request->user()->getAuthIdentifier(),
            'expires_at' => $expiresAt,
            'verified' => false,
        ]]);

        return response()->json([
            'success' => true,
            'message' => 'Payment QR generated.',
            ...$qr,
            'amount' => $amount,
            'currency' => $currency,
            'merchantName' => config('services.bakong.merchant_name'),
            'expiresAt' => $expiresAt,
        ]);
    }

    public function checkKhqr(
        Request $request,
        BakongKhqrService $bakong,
        PaymentServiceClient $paymentService,
    ): JsonResponse {
        $validated = $request->validate([
            'md5' => ['required', 'string', 'regex:/\A[a-f0-9]{32}\z/i'],
            'order_id' => ['nullable', 'integer', 'min:1'],
            'transaction_id' => ['required_without:order_id', 'nullable', 'uuid'],
        ]);
        $md5 = $validated['md5'];
        $order = null;

        if (isset($validated['order_id'])) {
            $order = Order::query()
                ->whereKey($validated['order_id'])
                ->where('user_id', $request->user()->getAuthIdentifier())
                ->firstOrFail();
            abort_unless(
                $order->payment_method === 'khqr'
                    && is_string($order->khqr_md5)
                    && hash_equals($order->khqr_md5, $md5),
                403,
            );
        } else {
            $attempt = session('khqr_checkout');
            abort_unless(
                is_array($attempt)
                    && ($attempt['user_id'] ?? null) === (int) $request->user()->getAuthIdentifier()
                    && ($attempt['transaction_id'] ?? null) === $request->input('transaction_id')
                    && ($attempt['expires_at'] ?? 0) >= now()->timestamp
                    && is_string($attempt['md5'] ?? null)
                    && hash_equals($attempt['md5'], $md5),
                403,
            );
        }

        $checkoutAttempt = session('khqr_checkout');
        $transactionId = $order?->transaction_id
            ?? (is_array($checkoutAttempt) ? ($checkoutAttempt['transaction_id'] ?? null) : null)
            ?? ($validated['transaction_id'] ?? null);
        if ($paymentService->enabled() && is_string($transactionId) && Str::isUuid($transactionId)) {
            try {
                $result = $paymentService->verifyKhqrIntent(
                    $transactionId,
                    $md5,
                    $request->header('X-Correlation-ID'),
                );
            } catch (PaymentIntentNotFound) {
                $result = $bakong->checkTransactionByMd5($md5);
            } catch (PaymentServiceUnavailable $exception) {
                report($exception);

                return response()->json([
                    'success' => false,
                    'paid' => false,
                    'limit_reached' => false,
                    'md5' => $md5,
                    'message' => 'Payment verification is temporarily unavailable. Retry with the same transaction.',
                ], 503);
            }
        } else {
            $result = $bakong->checkTransactionByMd5($md5);
        }
        $paymentResult = [
            'success' => (bool) $result['paid'],
            'paid' => $result['paid'],
            'limit_reached' => $result['limit_reached'],
            'md5' => $result['md5'],
            'message' => $result['message'],
        ];
        if (! $result['paid']) {
            return response()->json($paymentResult);
        }

        session()->put('verified_khqr_md5', $md5);
        if ($order === null) {
            $attempt['verified'] = true;
            $attempt['verified_at'] = now()->timestamp;
            session(['khqr_checkout' => $attempt]);

            return response()->json($paymentResult);
        }

        $fulfillmentRequested = false;
        $transactionId = $order->transaction_id ?? $order->order_number;
        $paymentIntentId = is_array($checkoutAttempt)
            && is_string($checkoutAttempt['payment_intent_id'] ?? null)
            ? $checkoutAttempt['payment_intent_id']
            : null;
        DB::transaction(function () use ($order, $paymentIntentId, &$fulfillmentRequested, &$transactionId): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            if ($lockedOrder->payment_status === 'paid') {
                return;
            }
            abort_unless($lockedOrder->payment_status === 'pending' && $lockedOrder->status === 'pending', 422);
            $lockedOrder->update([
                'payment_status' => 'paid',
                'payment_verified_at' => now(),
                'status' => 'preparing',
                'payment_service_intent_id' => $paymentIntentId ?? $lockedOrder->payment_service_intent_id,
            ]);
            $lockedOrder->inventoryReservations()->whereNull('released_at')->update(['committed_at' => now()]);
            ActivityLog::record('payment_verified', 'Verified KHQR payment for order '.$lockedOrder->order_number.'.', $lockedOrder);
            $transactionId = $lockedOrder->transaction_id ?? $lockedOrder->order_number;
            $fulfillmentRequested = true;
        }, attempts: 3);

        if ($fulfillmentRequested) {
            event(new OrderFulfillmentRequested((int) $order->getKey(), $transactionId));
            Notification::send(
                User::query()->whereIn('role', ['super_admin', 'admin'])->get(),
                new OrderActivityNotification(
                    'KHQR payment verified',
                    'KHQR payment for order '.$order->order_number.' was verified.',
                    route('admin.orders.show', $order),
                    'payment_verified',
                    (int) $order->getKey(),
                ),
            );
        }

        return response()->json($paymentResult);
    }

    public function placeOrder(
        Request $request,
        ShoppingCart $cart,
        DeliveryPricing $deliveryPricing,
        ReferralTrackingService $referralTracking,
        GrowthExperimentAssigner $experimentAssigner,
    ): JsonResponse|RedirectResponse {
        $request->merge([
            'transaction_id' => $request->input('transaction_id')
                ?? $request->header('Idempotency-Key')
                ?? (string) Str::uuid(),
        ]);
        $request->merge([
            'idempotency_key' => $request->input('idempotency_key')
                ?? $request->header('Idempotency-Key')
                ?? $request->input('transaction_id'),
        ]);
        $validated = $request->validate([
            'transaction_id' => ['required', 'uuid'],
            'idempotency_key' => ['required', 'uuid'],
            'payment_method' => ['required', 'in:stripe,online,cash,cod,khqr,bank_transfer,wallet'],
            'payment_slip' => ['required_if:payment_method,online,bank_transfer', 'nullable', 'image', 'max:5120'],
            'khqr_md5' => ['nullable', 'string', 'regex:/\A[a-f0-9]{32}\z/i'],
            'khqr_paid' => ['nullable', 'boolean'],
            'shipping_name' => ['required', 'string', 'max:160'],
            'shipping_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'shipping_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'shipping_lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);
        if ($validated['payment_method'] === 'stripe' && blank(config('services.stripe.secret'))) {
            return back()->withInput()->withErrors(['payment_method' => 'Card payments are not currently available.']);
        }

        $existingOrder = Order::query()
            ->where('idempotency_key', $validated['idempotency_key'])
            ->orWhere('transaction_id', $validated['transaction_id'])
            ->first();
        if ($existingOrder !== null) {
            abort_unless($existingOrder->user_id === $request->user()->id, 409);

            return $this->orderResponse($request, $existingOrder);
        }

        $lines = $cart->lines();
        abort_if($lines === [], 422, 'Your cart is empty.');
        $couponCode = session('coupon_code');
        $khqrAttempt = session('khqr_checkout');
        $verifiedKhqrMd5 = session('verified_khqr_md5');
        $verifiedKhqrAttempt = is_array($khqrAttempt)
            && ($khqrAttempt['verified'] ?? false) === true
            && ($khqrAttempt['transaction_id'] ?? null) === $validated['transaction_id']
            && ($khqrAttempt['user_id'] ?? null) === (int) $request->user()->getAuthIdentifier()
            && is_string($verifiedKhqrMd5)
            && is_string($khqrAttempt['md5'] ?? null)
            && hash_equals($verifiedKhqrMd5, $khqrAttempt['md5']);
        if ($verifiedKhqrAttempt && $validated['payment_method'] !== 'khqr') {
            throw ValidationException::withMessages([
                'payment_method' => 'This checkout has already been paid with KHQR. Please continue with KHQR to finish your order.',
            ]);
        }
        if ($request->boolean('khqr_paid') && (
            $validated['payment_method'] !== 'khqr'
            || ! $verifiedKhqrAttempt
        )) {
            throw ValidationException::withMessages([
                'payment_method' => 'The KHQR payment has not been verified. Please wait for payment confirmation and try again.',
            ]);
        }
        if ($verifiedKhqrAttempt && (
            ! is_string($validated['khqr_md5'] ?? null)
            || ! is_string($khqrAttempt['md5'] ?? null)
            || ! hash_equals($khqrAttempt['md5'], $validated['khqr_md5'])
        )) {
            throw ValidationException::withMessages([
                'payment_method' => 'The confirmed KHQR payment could not be matched to this checkout. Please contact the store before placing this order.',
            ]);
        }
        try {
            $order = DB::transaction(function () use ($lines, $validated, $request, $couponCode, $khqrAttempt, $verifiedKhqrMd5, $verifiedKhqrAttempt, $deliveryPricing, $referralTracking, $experimentAssigner): Order {
                $legacyOrder = Order::query()
                    ->where('transaction_id', $validated['transaction_id'])
                    ->whereNull('idempotency_key')
                    ->first();

                if ($legacyOrder !== null) {
                    abort_unless($legacyOrder->user_id === $request->user()->id, 409);

                    return $legacyOrder;
                }

                $reservationExpiresAt = now()->addMinutes(60);
                $order = Order::query()->firstOrCreate(
                    ['idempotency_key' => $validated['idempotency_key']],
                    [
                        'user_id' => $request->user()->id,
                        'order_number' => 'FAS-'.Str::upper(Str::random(8)),
                        'transaction_id' => $validated['transaction_id'],
                        'status' => 'pending',
                        'payment_method' => $validated['payment_method'],
                        'payment_status' => 'pending',
                        'subtotal' => 0,
                        'tax' => 0,
                        'delivery_fee' => 0,
                        'total' => 0,
                        'total_amount' => 0,
                        'order_type' => 'online',
                        'shipping_name' => $validated['shipping_name'],
                        'shipping_phone' => $validated['shipping_phone'],
                        'shipping_address' => $validated['shipping_address'],
                        'reservation_expires_at' => $reservationExpiresAt,
                    ],
                );
                abort_unless($order->user_id === $request->user()->id, 409);

                if (! $order->wasRecentlyCreated) {
                    return $order;
                }

                $coupon = is_string($couponCode)
                    ? Coupon::query()->where('code', $couponCode)->lockForUpdate()->first()
                    : null;
                usort($lines, fn (array $first, array $second): int => [
                    $first['product']->id,
                    $first['variant']?->id ?? 0,
                ] <=> [
                    $second['product']->id,
                    $second['variant']?->id ?? 0,
                ]);
                $subtotal = 0.0;

                foreach ($lines as $line) {
                    $product = Product::query()
                        ->where('product_id', $line['product']->id)
                        ->lockForUpdate()
                        ->first();

                    if ($product === null || ! $product->is_active) {
                        throw ValidationException::withMessages(['stock' => 'A product in your cart is no longer available.']);
                    }

                    $variant = $line['variant'] === null
                        ? null
                        : Variant::query()
                            ->where('product_id', $product->getKey())
                            ->where('variant_id', $line['variant']->id)
                            ->lockForUpdate()
                            ->first();

                    if ($line['variant'] !== null && $variant === null) {
                        throw ValidationException::withMessages(['stock' => 'A selected product option is no longer available.']);
                    }

                    if ($variant === null && $product->variants()->exists()) {
                        throw ValidationException::withMessages(['stock' => 'Choose an available size and color for '.$product->name.'.']);
                    }

                    $quantity = (int) $line['quantity'];
                    if ($product->stock < $quantity || $variant !== null && $variant->stock < $quantity) {
                        throw ValidationException::withMessages(['stock' => 'The requested quantity for '.$product->name.' is no longer available.']);
                    }

                    $unitPrice = max(0, (float) ($variant?->price ?? $product->effectivePrice()));
                    $item = $order->items()->create([
                        'product_id' => $product->getKey(),
                        'variant_id' => $variant?->getKey(),
                        'product_name' => $product->name,
                        'size' => $variant?->size,
                        'color' => $variant?->color,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'unit_cost' => $product->cost_price,
                    ]);
                    $subtotal += $unitPrice * $quantity;
                }

                if ($couponCode !== null && ($coupon === null || ! $coupon->isAvailableFor($subtotal))) {
                    throw ValidationException::withMessages([
                        'coupon_code' => 'The applied coupon is no longer available for this order.',
                    ]);
                }
                $discountAmount = $coupon?->discountFor($subtotal) ?? 0;
                if ($coupon !== null) {
                    $coupon->increment('used_count');
                }
                $settings = StoreSetting::query()->pluck('value', 'key');
                $taxRate = (float) $settings->get('tax_rate', 0);
                $exchangeRate = (float) $settings->get('currency_exchange_rate', 4100);
                $delivery = $deliveryPricing->quote($subtotal, $settings);
                $deliveryFee = $delivery['deliveryFee'];
                $tax = round(max(0, $subtotal - $discountAmount) * $taxRate / 100, 2);
                $total = round($subtotal - $discountAmount + $tax + $deliveryFee, 2);
                $currency = session('currency', 'USD');
                $expectedKhqrAmount = $currency === 'KHR'
                    ? round($total * $exchangeRate)
                    : $total;
                $currentKhqrAttempt = $validated['payment_method'] === 'khqr'
                    && is_array($khqrAttempt)
                    && is_string($validated['khqr_md5'] ?? null)
                    && is_string($khqrAttempt['md5'] ?? null)
                    && hash_equals($khqrAttempt['md5'], $validated['khqr_md5'])
                    && is_string($verifiedKhqrMd5)
                    && hash_equals($verifiedKhqrMd5, $validated['khqr_md5'])
                    && ($khqrAttempt['transaction_id'] ?? null) === $validated['transaction_id']
                    && ($khqrAttempt['user_id'] ?? null) === (int) $request->user()->getAuthIdentifier();
                $khqrVerified = $currentKhqrAttempt
                    && ($khqrAttempt['verified'] ?? false) === true
                    && $verifiedKhqrAttempt;
                if ($khqrVerified && (
                    ($khqrAttempt['currency'] ?? null) !== $currency
                    || abs((float) ($khqrAttempt['amount'] ?? 0) - $expectedKhqrAmount) >= 0.01
                )) {
                    throw ValidationException::withMessages([
                        'payment_method' => 'The confirmed KHQR amount does not match your current order total. Please contact the store before placing this order.',
                    ]);
                }
                $walletVerified = $validated['payment_method'] === 'wallet';
                if ($walletVerified) {
                    $walletOwner = User::query()
                        ->whereKey($request->user()->getAuthIdentifier())
                        ->lockForUpdate()
                        ->firstOrFail();
                    $balanceCents = (int) round((float) $walletOwner->wallet_balance * 100);
                    $orderTotalCents = (int) round($total * 100);
                    if ($balanceCents < $orderTotalCents) {
                        throw ValidationException::withMessages([
                            'payment_method' => 'Your wallet balance is not enough for this order.',
                        ]);
                    }

                    $walletOwner->wallet_balance = number_format(($balanceCents - $orderTotalCents) / 100, 2, '.', '');
                    $walletOwner->save();
                    WalletTransaction::query()->create([
                        'user_id' => $walletOwner->getAuthIdentifier(),
                        'type' => 'debit',
                        'amount' => number_format($orderTotalCents / 100, 2, '.', ''),
                        'description' => 'Order payment '.$order->order_number,
                        'reference_id' => $order->order_number,
                        'status' => 'completed',
                    ]);
                }
                $order->update([
                    'payment_slip' => $request->hasFile('payment_slip')
                        ? $request->file('payment_slip')->store('payment-slips', 'public')
                        : null,
                    'khqr_md5' => $currentKhqrAttempt ? $validated['khqr_md5'] : null,
                    'payment_service_intent_id' => $currentKhqrAttempt
                        ? ($khqrAttempt['payment_intent_id'] ?? null)
                        : null,
                    'payment_currency' => $currentKhqrAttempt ? $currency : null,
                    'payment_amount_minor' => $currentKhqrAttempt
                        ? ($currency === 'KHR'
                            ? (int) round($expectedKhqrAmount)
                            : (int) round($expectedKhqrAmount * 100))
                        : null,
                    'payment_status' => $khqrVerified || $walletVerified
                        ? 'paid'
                        : 'pending',
                    'payment_verified_at' => $khqrVerified || $walletVerified ? now() : null,
                    'status' => in_array($validated['payment_method'], ['khqr', 'wallet'], true)
                        ? ($khqrVerified || $walletVerified ? 'preparing' : 'pending')
                        : 'pending',
                    'subtotal' => $subtotal,
                    'coupon_code' => $coupon?->code,
                    'discount_amount' => $discountAmount,
                    'tax' => $tax,
                    'delivery_fee' => $deliveryFee,
                    'total' => $total,
                    'total_amount' => $total,
                    'shipping_lat' => $validated['shipping_lat'] ?? null,
                    'shipping_lng' => $validated['shipping_lng'] ?? null,
                ]);
                $referralTracking->attributeOrder($request, $order);
                $experimentAssigner->recordOrder($request, $order);

                return $order;
            }, attempts: 3);
        } catch (QueryException $exception) {
            $existingOrder = Order::query()
                ->where('idempotency_key', $validated['idempotency_key'])
                ->orWhere('transaction_id', $validated['transaction_id'])
                ->first();

            if ($existingOrder === null) {
                throw $exception;
            }

            abort_unless($existingOrder->user_id === $request->user()->id, 409);

            return $this->orderResponse($request, $existingOrder);
        }

        if ($order->wasRecentlyCreated) {
            ProcessOrderSaga::dispatch($order->id)->afterCommit();
            $cart->clear();
            session()->forget(['coupon_code', 'khqr_checkout', 'verified_khqr_md5']);
            $paymentMethod = str_replace('_', ' ', $order->payment_method);
            $message = 'Order '.$order->order_number.' was placed using '.$paymentMethod.'.';
            if ($order->payment_method === 'bank_transfer') {
                $message .= ' The bank transfer slip needs verification.';
            }

            Notification::send(
                User::query()->whereIn('role', ['super_admin', 'admin'])->get(),
                new OrderActivityNotification(
                    'New order placed',
                    $message,
                    route('admin.orders.show', $order),
                    'order_placed',
                    (int) $order->getKey(),
                ),
            );
        }

        return $this->orderResponse($request, $order);
    }

    private function orderResponse(Request $request, Order $order): JsonResponse|RedirectResponse
    {
        $successRoute = $order->payment_status === 'paid'
            ? 'checkout.payment-success'
            : 'checkout.order-success';

        if ($request->expectsJson() || $request->ajax()) {
            session()->flash('success', 'Your order has been received.');

            return response()->json([
                'success' => true,
                'message' => 'Your order has been received.',
                'redirect_url' => route($successRoute, $order),
            ]);
        }

        return to_route($successRoute, $order)->with('success', 'Your order has been received.');
    }

    public function orderSuccess(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 404);

        return view('frontend.checkout.order_success', compact('order'));
    }

    public function paymentSuccess(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 404);
        abort_unless($order->payment_status === 'paid', 404);

        return view('frontend.checkout.payment_success', compact('order'));
    }

    public function paymentReturn(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 404);

        return to_route('checkout.order-success', $order);
    }

    public function status(Order $order): JsonResponse
    {
        abort_unless($order->user_id === auth()->id(), 404);

        return response()->json([
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'checkout_url' => $order->stripe_checkout_url,
        ]);
    }

    public function submitPayment(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === auth()->id(), 404);
        abort_unless(in_array($order->payment_method, ['online', 'bank_transfer', 'khqr'], true) && $order->payment_status === 'pending', 422);
        $validated = $request->validate(['payment_slip' => ['required', 'image', 'max:5120']]);
        $path = $request->file('payment_slip')->store('payment-slips', 'public');
        $order->update(['payment_slip' => $path]);

        return back()->with('success', 'Payment slip uploaded for verification.');
    }

    private function checkoutSummary(ShoppingCart $cart, DeliveryPricing $deliveryPricing): array
    {
        $lines = $cart->lines();
        $subtotal = $cart->subtotal();
        $settings = StoreSetting::pluck('value', 'key');
        request()->attributes->set('store_settings', $settings);
        $taxRate = (float) $settings->get('tax_rate', 0);
        $delivery = $deliveryPricing->quote($subtotal, $settings);
        $couponCode = session('coupon_code');
        $coupon = is_string($couponCode) ? Coupon::query()->where('code', $couponCode)->first() : null;
        if ($coupon === null || ! $coupon->isAvailableFor($subtotal)) {
            $coupon = null;
            session()->forget('coupon_code');
        }

        $discountAmount = $coupon?->discountFor($subtotal) ?? 0;
        $tax = round(max(0, $subtotal - $discountAmount) * $taxRate / 100, 2);

        return [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'taxRate' => $taxRate,
            'tax' => $tax,
            ...$delivery,
            'couponCode' => $coupon?->code,
            'discountAmount' => $discountAmount,
            'total' => round($subtotal - $discountAmount + $tax + $delivery['deliveryFee'], 2),
            'exchangeRate' => (float) $settings->get('currency_exchange_rate', 4100),
            'storeName' => (string) $settings->get('store_name', 'Fashion'),
            'bankTransferBankName' => $settings->get('bank_transfer_bank_name'),
            'bankTransferAccountName' => $settings->get('bank_transfer_account_name'),
            'bankTransferAccountNumber' => $settings->get('bank_transfer_account_number'),
            'checkoutCurrency' => session('currency', 'USD'),
        ];
    }
}
