<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SendTelegramOrderPreparationAlert implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public int $timeout = 10;

    public int $uniqueFor = 86400;

    public array $backoff = [5, 15, 30, 60];

    public function __construct(public readonly int $orderId) {}

    public function handle(): void
    {
        if (! config('services.telegram.notify_enabled')) {
            Log::info('Telegram order preparation notifications are disabled.', [
                'order_id' => $this->orderId,
            ]);

            return;
        }

        $botToken = trim((string) config('services.telegram.bot_token'));
        $chatId = trim((string) config('services.telegram.order_group_chat_id'));
        if ($botToken === '' || $chatId === '') {
            Log::warning('Telegram order notification is enabled without complete bot configuration.', [
                'order_id' => $this->orderId,
                'chat_id' => $chatId !== '' ? $chatId : null,
                'bot_token_configured' => $botToken !== '',
            ]);

            return;
        }

        $order = Order::query()
            ->with(['user', 'items.product', 'items.variant'])
            ->findOrFail($this->orderId);

        if ($order->payment_status !== 'paid' || $order->telegram_notified_at !== null) {
            return;
        }

        $message = $this->formatMessage($order);

        try {
            $response = Http::connectTimeout(3)
                ->timeout(5)
                ->post('https://api.telegram.org/bot'.$botToken.'/sendMessage', [
                    'chat_id' => $chatId,
                    'text' => $message,
                ]);
            $response->throw();
        } catch (RequestException $exception) {
            $failedResponse = $exception->response;
            $this->logDeliveryFailure(
                $chatId,
                $failedResponse->status(),
                $failedResponse->body(),
                $failedResponse->json('description'),
                errorType: RequestException::class,
            );

            throw new RuntimeException(
                'Telegram order preparation notification failed with HTTP status '.$failedResponse->status(),
            );
        } catch (ConnectionException $exception) {
            $this->logDeliveryFailure(
                $chatId,
                null,
                null,
                null,
                str_replace($botToken, '[REDACTED]', $exception->getMessage()),
            );

            throw new RuntimeException('Telegram order preparation notification connection failed.');
        }

        if ($response->status() !== 200 || $response->json('ok') !== true) {
            $this->logDeliveryFailure(
                $chatId,
                $response->status(),
                $response->body(),
                $response->json('description'),
            );

            throw new RuntimeException(
                'Telegram order preparation notification was not confirmed with HTTP 200 and ok=true.',
            );
        }

        Order::query()
            ->whereKey($order->getKey())
            ->whereNull('telegram_notified_at')
            ->update(['telegram_notified_at' => now()]);
    }

    private function logDeliveryFailure(
        string $chatId,
        ?int $httpStatus,
        ?string $responseBody,
        mixed $telegramDescription,
        ?string $connectionError = null,
        ?string $errorType = null,
    ): void {
        $context = [
            'http_status' => $httpStatus,
            'response_body' => $responseBody,
            'telegram_description' => is_string($telegramDescription) ? $telegramDescription : null,
            'chat_id' => $chatId,
            'order_id' => $this->orderId,
        ];

        if ($connectionError !== null) {
            $context['error_type'] = ConnectionException::class;
            $context['connection_error'] = $connectionError;
        } elseif ($errorType !== null) {
            $context['error_type'] = $errorType;
        }

        Log::warning('Telegram order preparation notification delivery failed.', $context);
    }

    public function uniqueId(): string
    {
        return (string) $this->orderId;
    }

    public function uniqueVia(): Repository
    {
        return Cache::driver();
    }

    private function formatMessage(Order $order): string
    {
        $customerName = filled($order->shipping_name)
            ? $order->shipping_name
            : $order->user?->name;
        $contact = filled($order->shipping_phone)
            ? $order->shipping_phone
            : (filled($order->user?->phone) ? $order->user->phone : $order->user?->email);
        $address = filled($order->shipping_address)
            ? $order->shipping_address
            : ($order->order_type === 'pos' ? 'In-store pickup' : 'Pickup / no address provided');
        $paidAt = $order->paid_at ?? $order->payment_verified_at ?? $order->updated_at ?? now();
        $orderCurrency = strtoupper((string) config('services.stripe.currency', 'usd'));
        $paymentCurrency = strtoupper((string) ($order->payment_currency ?: $orderCurrency));
        $method = match ($order->payment_method) {
            'khqr' => 'Bakong KHQR',
            'stripe' => 'Card (Stripe)',
            'online' => 'Online payment',
            'bank_transfer' => 'Bank transfer',
            'wallet' => 'Wallet',
            'cash' => 'Cash',
            'cod' => 'Cash on delivery',
            default => ucfirst(str_replace('_', ' ', (string) $order->payment_method)),
        };

        $lines = [
            'Payment Confirmed — Prepare Customer Order',
            'For: Admin, Staff, Cashier',
            '',
            'Order Number / Code: '.$this->clean($order->order_number, (string) $order->getKey()),
            'Timestamp: '.$paidAt->format('Y-m-d H:i:s T'),
            'Customer Name: '.$this->clean($customerName, 'Not provided'),
            'Phone / Contact: '.$this->clean($contact, 'Not provided'),
            'Delivery / Pickup Address or Notes: '.$this->clean($address, 'Not provided'),
            'Payment Method: '.$method,
            'Payment Status: PAID',
            'Total Amount: '.$orderCurrency.' '.number_format((float) $order->total, 2, '.', ','),
        ];

        if ($order->payment_amount_minor !== null && $paymentCurrency !== $orderCurrency) {
            $paymentAmount = $paymentCurrency === 'KHR'
                ? number_format((int) $order->payment_amount_minor, 0, '.', ',')
                : number_format((int) $order->payment_amount_minor / 100, 2, '.', ',');

            $lines[] = 'Paid Amount: '.$paymentCurrency.' '.$paymentAmount;
        }

        $lines[] = '';
        $lines[] = 'Items to Prepare:';

        foreach ($order->items as $index => $item) {
            $size = filled($item->size) ? $item->size : $item->variant?->size;
            $color = filled($item->color) ? $item->color : $item->variant?->color;
            $variant = collect([
                filled($size) ? 'Size: '.$this->clean($size, '') : null,
                filled($color) ? 'Color: '.$this->clean($color, '') : null,
            ])->filter()->implode(', ');
            $productName = filled($item->product_name) ? $item->product_name : $item->product?->name;
            $sku = $item->product?->sku;
            $subtotal = (float) $item->unit_price * (int) $item->quantity;

            $lines[] = ($index + 1).'. '.$this->clean($productName, 'Unknown product')
                .' | Variant: '.$this->clean($variant, 'N/A')
                .' | SKU: '.$this->clean($sku, 'N/A')
                .' | Quantity: '.$item->quantity
                .' | Subtotal: '.$orderCurrency.' '.number_format($subtotal, 2, '.', ',');
        }

        if ($order->items->isEmpty()) {
            $lines[] = 'No order items were found.';
        }

        return implode("\n", $lines);
    }

    private function clean(?string $value, string $fallback): string
    {
        $cleanedValue = preg_replace('/[\r\n\t]+/u', ' ', trim((string) $value)) ?? '';

        return $cleanedValue !== '' ? $cleanedValue : $fallback;
    }
}
