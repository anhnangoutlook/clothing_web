@php
    $storeName = $storeSettings->get('store_name', 'Fashion');
    $storeLogo = $storeSettings->get('logo_url');
    $exchangeRate = (float) $storeSettings->get('currency_exchange_rate', '4100');
    $invoiceDate = $order->created_at?->format('M d, Y') ?? '—';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('app.invoice.title') }} {{ $order->order_number }} · {{ $storeName }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            background: #f1f5f9;
            color: #0f172a;
            font-family: Arial, sans-serif;
        }
        .invoice {
            width: min(900px, calc(100% - 32px));
            margin: 32px auto;
            padding: 48px;
            background: #fff;
            box-shadow: 0 12px 40px rgb(15 23 42 / 10%);
        }
        .invoice-header,
        .invoice-meta,
        .invoice-total-line {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
        }
        .invoice-brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .invoice-brand img {
            max-width: 88px;
            max-height: 64px;
            object-fit: contain;
        }
        .invoice-brand h1,
        .invoice-title h2 {
            margin: 0;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h2 {
            font-size: 30px;
            letter-spacing: 0.08em;
        }
        .invoice-title p,
        .invoice-meta p,
        .invoice-total-line p {
            margin: 7px 0 0;
            color: #64748b;
        }
        .invoice-meta {
            margin: 36px 0;
            padding: 22px 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        .invoice-meta h3 {
            margin: 0 0 10px;
            font-size: 12px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        .invoice-meta p {
            color: #334155;
            line-height: 1.5;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        th,
        td {
            padding: 13px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        td:last-child,
        th:last-child {
            text-align: right;
        }
        .invoice-summary {
            width: min(360px, 100%);
            margin: 24px 0 0 auto;
        }
        .invoice-total-line {
            padding: 9px 0;
            font-size: 14px;
        }
        .invoice-grand-total {
            margin-top: 8px;
            padding-top: 16px;
            border-top: 2px solid #0f172a;
            font-size: 18px;
            font-weight: 700;
        }
        .invoice-actions {
            width: min(900px, calc(100% - 32px));
            margin: 0 auto 32px;
            text-align: right;
        }
        .invoice-actions button {
            border: 0;
            border-radius: 9999px;
            background: #0f172a;
            padding: 12px 20px;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }
        @media (max-width: 640px) {
            .invoice {
                padding: 24px 18px;
            }
            .invoice-header,
            .invoice-meta {
                flex-direction: column;
            }
            .invoice-title {
                text-align: left;
            }
            th,
            td {
                padding: 10px 6px;
                font-size: 12px;
            }
        }
        @media print {
            body {
                background: #fff;
            }
            .invoice {
                width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            .invoice-actions {
                display: none !important;
            }
            th {
                background: #f8fafc !important;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
<main class="invoice">
    <header class="invoice-header">
        <div class="invoice-brand">
            @if ($storeLogo)
                <img src="{{ str_starts_with($storeLogo, 'http') ? $storeLogo : asset('storage/'.$storeLogo) }}" alt="{{ $storeName }}">
            @endif
            <h1>{{ $storeName }}</h1>
        </div>
        <div class="invoice-title">
            <h2>{{ __('app.invoice.title') }}</h2>
            <p>{{ __('app.invoice.order_number', ['number' => $order->order_number]) }}</p>
            <p>{{ $invoiceDate }}</p>
        </div>
    </header>
    <section class="invoice-meta">
        <div>
            <h3>{{ __('app.invoice.bill_to') }}</h3>
            <p><strong>{{ $order->shipping_name ?? $order->user?->name ?? __('app.invoice.customer') }}</strong><br>
                {{ $order->user?->email ?? '' }}<br>
                {{ $order->shipping_phone ?? $order->user?->phone ?? '' }}<br>
                {{ $order->shipping_address ?? '' }}</p>
        </div>
        <div>
            <h3>{{ __('app.invoice.payment') }}</h3>
            <p>{{ ucwords(str_replace('_', ' ', $order->payment_method ?? '—')) }}<br>
                {{ __('app.invoice.status') }}: {{ ucfirst($order->payment_status ?? 'pending') }}<br>
                @if ($order->payment_verified_at)
                    {{ __('app.invoice.verified') }} {{ $order->payment_verified_at->format('M d, Y') }}
                @endif
            </p>
        </div>
    </section>
    <table>
        <thead><tr><th>{{ __('app.invoice.product') }}</th><th>{{ __('app.invoice.color_size') }}</th><th>{{ __('app.invoice.quantity') }}</th><th>{{ __('app.invoice.unit_price') }}</th><th>{{ __('app.invoice.subtotal') }}</th></tr></thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->color ?: '—' }} / {{ $item->size ?: '—' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format((float) $item->unit_price, 2) }}</td>
                    <td>${{ number_format((float) $item->unit_price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <section class="invoice-summary">
        <div class="invoice-total-line"><span>{{ __('app.invoice.subtotal') }}</span><strong>${{ number_format((float) $order->subtotal, 2) }}</strong></div>
        @if ($order->coupon_code)
            <div class="invoice-total-line"><span>{{ __('app.invoice.coupon') }} ({{ $order->coupon_code }})</span><strong>−${{ number_format((float) $order->discount_amount, 2) }}</strong></div>
        @endif
        <div class="invoice-total-line"><span>{{ __('app.invoice.tax') }}</span><strong>${{ number_format((float) $order->tax, 2) }}</strong></div>
        <div class="invoice-total-line"><span>{{ __('app.invoice.delivery') }}</span><strong>${{ number_format((float) $order->delivery_fee, 2) }}</strong></div>
        <div class="invoice-total-line invoice-grand-total"><span>{{ __('app.invoice.grand_total') }}</span><strong>${{ number_format((float) $order->total, 2) }}</strong></div>
        <p>KHR {{ number_format(round((float) $order->total * $exchangeRate), 0) }}</p>
    </section>
</main>
<div class="invoice-actions"><button type="button" data-print-invoice onclick="window.print()">{{ __('app.invoice.print_save') }}</button></div>
</body>
</html>
