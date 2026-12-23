<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StripeGateway
{
    public function createCheckoutSession(Order $order): array
    {
        $secret = $this->secretKey();
        $lineItems = [];
        foreach ($order->items->values() as $index => $item) {
            $lineItems = array_merge($lineItems, [
                'line_items['.$index.'][price_data][currency]' => config('services.stripe.currency'),
                'line_items['.$index.'][price_data][unit_amount]' => (int) round((float) $item->unit_price * 100),
                'line_items['.$index.'][price_data][product_data][name]' => $item->product_name,
                'line_items['.$index.'][quantity]' => $item->quantity,
            ]);
        }

        if ((float) $order->delivery_fee > 0) {
            $index = $order->items->count();
            $lineItems = array_merge($lineItems, [
                'line_items['.$index.'][price_data][currency]' => config('services.stripe.currency'),
                'line_items['.$index.'][price_data][unit_amount]' => (int) round((float) $order->delivery_fee * 100),
                'line_items['.$index.'][price_data][product_data][name]' => 'Delivery fee',
                'line_items['.$index.'][quantity]' => 1,
            ]);
        }

        $response = Http::withToken($secret)
            ->acceptJson()
            ->asForm()
            ->timeout(15)
            ->withHeaders(['Idempotency-Key' => 'checkout-'.$order->transaction_id])
            ->post('https://api.stripe.com/v1/checkout/sessions', array_merge([
                'mode' => 'payment',
                'success_url' => route('checkout.payment-return', $order, true).'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('checkout.payment-return', $order, true).'?cancelled=1',
                'expires_at' => $order->reservation_expires_at->timestamp,
                'customer_email' => $order->user?->email,
                'metadata[order_id]' => (string) $order->id,
                'metadata[transaction_id]' => $order->transaction_id,
                'payment_intent_data[metadata][order_id]' => (string) $order->id,
                'payment_intent_data[metadata][transaction_id]' => $order->transaction_id,
            ], $lineItems))
            ->throw()
            ->json();

        if (! is_string($response['id'] ?? null) || ! is_string($response['url'] ?? null)) {
            throw new RuntimeException('Stripe returned an invalid Checkout Session response.');
        }

        return ['id' => $response['id'], 'url' => $response['url']];
    }

    public function verifyWebhook(Request $request): array
    {
        $secret = (string) config('services.stripe.webhook_secret');
        if ($secret === '') {
            throw new HttpException(503, 'Stripe webhook verification is not configured.');
        }

        $header = $request->header('Stripe-Signature', '');
        $parts = [];
        foreach (explode(',', $header) as $component) {
            [$key, $value] = array_pad(explode('=', $component, 2), 2, '');
            $parts[$key][] = $value;
        }

        $timestamp = filter_var($parts['t'][0] ?? null, FILTER_VALIDATE_INT);
        $signatures = $parts['v1'] ?? [];
        if ($timestamp === false || $timestamp === null || abs(time() - $timestamp) > 300 || $signatures === []) {
            throw new HttpException(400, 'Invalid Stripe webhook signature.');
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);
        if (! collect($signatures)->contains(fn (string $signature): bool => hash_equals($expected, $signature))) {
            throw new HttpException(400, 'Invalid Stripe webhook signature.');
        }

        $event = json_decode($request->getContent(), true);
        if (! is_array($event) || ! is_string($event['id'] ?? null) || ! is_string($event['type'] ?? null)) {
            throw new HttpException(400, 'Invalid Stripe webhook payload.');
        }

        return $event;
    }

    public function refund(string $paymentIntentId, string $transactionId): void
    {
        Http::withToken($this->secretKey())
            ->acceptJson()
            ->asForm()
            ->timeout(15)
            ->withHeaders(['Idempotency-Key' => 'refund-'.$transactionId])
            ->post('https://api.stripe.com/v1/refunds', ['payment_intent' => $paymentIntentId])
            ->throw();
    }

    private function secretKey(): string
    {
        $secret = (string) config('services.stripe.secret');
        if ($secret === '') {
            throw new RuntimeException('STRIPE_SECRET must be configured before accepting card payments.');
        }

        return $secret;
    }
}
