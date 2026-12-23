@extends('frontend.layouts.master')

@section('title', __('shop.wallet_page.title').' — Fashion')

@section('content')
<style>
    .wallet-khqr-modal {
        position: fixed;
        inset: 0;
        z-index: 200;
        display: grid;
        place-items: center;
        padding: 16px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 180ms ease, visibility 180ms ease;
    }
    .wallet-khqr-modal[hidden] {
        display: none;
    }
    .wallet-khqr-modal.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }
    .wallet-khqr-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(10, 14, 20, 0.85);
        backdrop-filter: blur(10px);
    }
    .wallet-khqr-dialog {
        position: relative;
        z-index: 1;
        width: 92%;
        max-width: 440px;
        max-height: 94dvh;
        overflow-y: auto;
        opacity: 0;
        transform: scale(0.96) translateY(8px);
        transition: opacity 180ms ease, transform 180ms ease;
    }
    .wallet-khqr-modal.is-open .wallet-khqr-dialog {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
    .wallet-khqr-heading {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 3;
        width: 40px;
        height: 40px;
    }
    .wallet-khqr-close {
        position: absolute;
        top: 0;
        right: 0;
        display: grid;
        width: 40px;
        height: 40px;
        place-items: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        font-size: 24px;
        line-height: 1;
    }
    .wallet-khqr-form {
        margin-bottom: 14px;
        border: 1px solid rgb(255 255 255 / 18%);
        border-radius: 14px;
        background: rgb(255 255 255 / 8%);
        padding: 14px;
        color: #fff;
    }
    .wallet-khqr-card {
        min-height: 580px;
        overflow: hidden;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.45);
    }
    .wallet-khqr-card-header {
        position: relative;
        display: grid;
        height: 68px;
        place-items: center;
        background: #E1232E;
    }
    .wallet-khqr-card-header img {
        width: auto;
        height: 32px;
        object-fit: contain;
    }
    .wallet-khqr-card-header::after {
        position: absolute;
        right: 18px;
        bottom: -12px;
        z-index: 2;
        width: 24px;
        height: 18px;
        background: #E1232E;
        clip-path: polygon(0 0, 100% 0, 100% 100%);
        content: "";
    }
    .wallet-khqr-merchant {
        padding: 18px 24px 14px;
    }
    .wallet-khqr-amount {
        color: #0f172a;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.25;
    }
    .wallet-khqr-merchant > p:first-child {
        font-size: 16px;
    }
    .wallet-khqr-divider {
        border-top: 1.5px dashed #cbd5e1;
    }
    .wallet-khqr-code-section {
        display: flex;
        justify-content: center;
        padding: 22px 24px 12px;
    }
    .wallet-khqr-code-wrap {
        display: block;
        width: 280px !important;
        height: 280px !important;
    }
    .wallet-khqr-code-wrap [data-wallet-qr-code] canvas,
    .wallet-khqr-code-wrap [data-wallet-qr-code] img {
        display: block;
        width: 280px !important;
        height: 280px !important;
    }
    .wallet-khqr-code-wrap {
        position: relative;
    }
    .wallet-khqr-emblem {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 56px;
        height: 56px;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #fff;
        object-fit: cover;
        transform: translate(-50%, -50%);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }
    .wallet-khqr-controls {
        color: #0f172a;
        text-align: center;
    }
    .wallet-khqr-countdown {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 999px;
        background: #f1f5f9;
        padding: 6px 16px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }
    .wallet-khqr-countdown svg {
        width: 16px;
        height: 16px;
    }
    .wallet-khqr-controls [data-wallet-topup-status] {
        color: #64748b;
        font-size: 12px;
    }
    .wallet-khqr-action-row {
        display: flex;
        justify-content: center;
        gap: 12px;
        padding: 16px 20px 20px;
    }
    .wallet-khqr-download {
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        background: #fff;
        padding: 10px 20px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
        transition: background 160ms ease;
    }
    .wallet-khqr-download:hover {
        background: #f8fafc;
    }
    .wallet-khqr-cancel {
        border-radius: 999px;
        background: #f8fafc;
        padding: 10px 20px;
        color: #64748b;
        font-size: 14px;
        transition: background 160ms ease, color 160ms ease;
    }
    .wallet-khqr-cancel:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .wallet-khqr-status-dot {
        width: 8px;
        height: 8px;
        flex: 0 0 auto;
        border-radius: 50%;
        background: #f59e0b;
        animation: walletKhqrPulse 1.5s ease-in-out infinite;
    }
    @keyframes walletKhqrPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.78); }
    }
    body.wallet-khqr-open {
        overflow: hidden;
    }
    @media (prefers-reduced-motion: reduce) {
        .wallet-khqr-modal,
        .wallet-khqr-dialog {
            transition: none;
        }
        .wallet-khqr-status-dot {
            animation: none;
        }
    }
</style>
<section class="mx-auto max-w-[1280px] px-5 py-10 lg:px-10">
    <a href="{{ route('profile.index') }}" class="inline-flex text-slate-500 hover:text-orange-600" aria-label="{{ __('app.actions.back') }}" title="{{ __('app.actions.back') }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg></a>
    <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-3xl font-semibold">{{ __('shop.wallet_page.title') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('shop.wallet_page.topups_notice') }}</p>
        </div>
        <button type="button" data-wallet-topup-open class="rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">{{ __('shop.wallet_page.top_up') }}</button>
    </div>
    <section class="mt-7 rounded-2xl bg-slate-900 p-6 text-white sm:p-8">
        <p class="text-sm text-slate-300">{{ __('shop.wallet_page.balance') }}</p>
        <p data-wallet-balance-usd class="mt-2 text-4xl font-semibold">${{ number_format($walletBalance, 2) }}</p>
        <p data-wallet-balance-khr class="mt-2 text-sm text-slate-300">៛{{ number_format($walletBalanceKhr) }}</p>
    </section>
    <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <h2 class="font-semibold">{{ __('shop.wallet_page.history') }}</h2>
            <span class="text-xs text-slate-500">{{ __('shop.wallet_page.amounts_currency') }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-3 font-semibold">{{ __('shop.wallet_page.date') }}</th><th class="px-5 py-3 font-semibold">{{ __('shop.wallet_page.description') }}</th><th class="px-5 py-3 font-semibold">{{ __('shop.wallet_page.type_status') }}</th><th class="px-5 py-3 text-right font-semibold">{{ __('shop.wallet_page.amount') }}</th><th class="px-5 py-3"></th></tr>
                </thead>
                <tbody data-wallet-transactions class="divide-y divide-slate-100">
                    @forelse ($transactions as $transaction)
                        @php($expiredPending = $transaction->status === 'pending' && $transaction->expires_at?->isPast())
                        <tr data-wallet-transaction="{{ $transaction->getKey() }}">
                            <td data-wallet-date class="whitespace-nowrap px-5 py-4 text-slate-500">{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                            <td data-wallet-description class="px-5 py-4 font-medium text-slate-800">{{ $transaction->description }}</td>
                            <td class="px-5 py-4">
                                <span data-wallet-type class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $transaction->type === 'credit' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ __('shop.wallet_page.'.$transaction->type) }}</span>
                                <span data-wallet-status class="ml-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ __('shop.wallet_page.'.($expiredPending ? 'expired' : $transaction->status)) }}</span>
                            </td>
                            <td data-wallet-amount class="whitespace-nowrap px-5 py-4 text-right font-semibold {{ $transaction->type === 'credit' ? 'text-emerald-700' : 'text-slate-900' }}">
                                {{ $transaction->type === 'credit' ? '+' : '−' }}${{ number_format((float) $transaction->amount, 2) }}
                                <span class="mt-1 block text-xs font-normal text-slate-500">៛{{ number_format(round((float) $transaction->amount * $exchangeRate)) }}</span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($transaction->type === 'credit' && $transaction->status === 'pending')
                                    <button type="button" data-wallet-check data-transaction-id="{{ $transaction->getKey() }}" class="whitespace-nowrap text-xs font-semibold text-orange-600 hover:text-orange-700">{{ __('shop.wallet_page.check_payment') }}</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr data-wallet-empty><td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">{{ __('shop.wallet_page.empty') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transactions->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $transactions->links() }}</div>
        @endif
    </section>
</section>
<div data-wallet-modal class="wallet-khqr-modal" hidden aria-hidden="true">
    <div data-wallet-modal-backdrop class="wallet-khqr-backdrop"></div>
    <section role="dialog" aria-modal="true" aria-label="{{ __('shop.wallet_page.scannable') }}" class="wallet-khqr-dialog">
        <header class="wallet-khqr-heading">
            <button type="button" data-wallet-topup-close aria-label="{{ __('shop.wallet_page.close') }}" class="wallet-khqr-close">×</button>
        </header>
        <form data-wallet-topup-form data-generate-url="{{ route('profile.wallet.top-up.generate') }}" data-check-url="{{ route('profile.wallet.top-up.check') }}" class="wallet-khqr-form">
            @csrf
            <label class="block text-sm font-semibold text-white">{{ __('shop.wallet_page.top_up_amount') }}
                <input type="number" name="amount" min="1" max="10000" step="0.01" value="10.00" required class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900">
            </label>
            <button type="submit" data-wallet-topup-submit class="mt-3 w-full rounded-full bg-orange-500 px-5 py-3 font-semibold text-white transition hover:bg-orange-600">{{ __('shop.wallet_page.generate') }}</button>
        </form>
        <div data-wallet-qr-panel hidden>
            <div class="wallet-khqr-card">
                <header class="wallet-khqr-card-header">
                    <img src="{{ asset('img/khqr.png') }}" alt="KHQR">
                </header>
                <div class="wallet-khqr-merchant">
                    <p class="text-sm font-semibold uppercase tracking-wide text-slate-800">{{ config('services.bakong.merchant_name', 'Fashion') }}</p>
                    <p data-wallet-qr-amount class="wallet-khqr-amount mt-1"></p>
                </div>
                <div class="wallet-khqr-divider"></div>
                <div class="wallet-khqr-code-section">
                    <div class="wallet-khqr-code-wrap" aria-label="{{ __('shop.wallet_page.scannable') }}">
                        <div data-wallet-qr-code></div>
                        <img src="{{ asset('img/bakong.png') }}" class="wallet-khqr-emblem" alt="Bakong">
                    </div>
                </div>
                <div class="wallet-khqr-controls">
                    <p class="wallet-khqr-countdown">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="10" cy="10" r="7.5"/><path stroke-linecap="round" d="M10 5.5V10l3 1.8"/></svg>
                        <strong data-wallet-countdown>05:00</strong>
                    </p>
                    <p class="mt-2 flex min-h-5 items-center justify-center gap-2">
                        <span data-wallet-status-indicator class="wallet-khqr-status-dot" aria-hidden="true"></span>
                        <span data-wallet-topup-status role="status" aria-live="polite">{{ __('shop.wallet_page.waiting') }}</span>
                    </p>
                    <div class="wallet-khqr-action-row">
                        <button type="button" data-wallet-qr-download disabled class="wallet-khqr-download disabled:cursor-not-allowed disabled:opacity-50">{{ __('shop.wallet_page.download') }}</button>
                        <button type="button" data-wallet-topup-cancel class="wallet-khqr-cancel">{{ __('shop.wallet_page.cancel') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.querySelector('[data-wallet-modal]');
        const form = document.querySelector('[data-wallet-topup-form]');
        const submitButton = document.querySelector('[data-wallet-topup-submit]');
        const qrPanel = document.querySelector('[data-wallet-qr-panel]');
        const qrTarget = document.querySelector('[data-wallet-qr-code]');
        const qrAmount = document.querySelector('[data-wallet-qr-amount]');
        const status = document.querySelector('[data-wallet-topup-status]');
        const statusIndicator = document.querySelector('[data-wallet-status-indicator]');
        const countdown = document.querySelector('[data-wallet-countdown]');
        const downloadButton = document.querySelector('[data-wallet-qr-download]');
        const modalBackdrop = document.querySelector('[data-wallet-modal-backdrop]');
        const topUpOpenButton = document.querySelector('[data-wallet-topup-open]');
        const topUpCancelButton = document.querySelector('[data-wallet-topup-cancel]');
        const transactionList = document.querySelector('[data-wallet-transactions]');
        const balanceUsd = document.querySelector('[data-wallet-balance-usd]');
        const balanceKhr = document.querySelector('[data-wallet-balance-khr]');
        let currentTransactionId = null;
        let expiresAt = null;
        let pollingTimer = null;
        let countdownTimer = null;
        let checkInProgress = false;
        let modalCloseTimer = null;
        let modalReturnFocus = null;
        let modalOpen = false;
        const labels = {
            credit: @js(__('shop.wallet_page.credit')),
            debit: @js(__('shop.wallet_page.debit')),
            pending: @js(__('shop.wallet_page.pending')),
            completed: @js(__('shop.wallet_page.completed')),
            failed: @js(__('shop.wallet_page.failed')),
            expired: @js(__('shop.wallet_page.expired')),
            cancelled: @js(__('shop.wallet_page.cancelled')),
            paymentReceived: @js(__('shop.wallet_page.payment_received')),
            qrExpiredChecking: @js(__('shop.wallet_page.qr_expired_checking')),
            generatingQr: @js(__('shop.wallet_page.generating_qr')),
            qrGeneratorUnavailable: @js(__('shop.wallet_page.qr_generator_unavailable')),
            waitingForPayment: @js(__('shop.wallet_page.waiting_for_payment')),
            qrNotReady: @js(__('shop.wallet_page.qr_not_ready')),
            checkPayment: @js(__('shop.wallet_page.check_payment')),
            walletCredit: @js(__('shop.wallet_page.wallet_credit')),
        };

        const formatUsd = (amount) => `$${Number(amount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        const formatKhr = (amount) => `៛${Math.round(Number(amount)).toLocaleString('en-US')}`;
        const stopTimers = () => {
            window.clearInterval(pollingTimer);
            window.clearInterval(countdownTimer);
            pollingTimer = null;
            countdownTimer = null;
        };
        const openModal = () => {
            if (modalOpen) {
                return;
            }

            modalReturnFocus = document.activeElement instanceof HTMLElement ? document.activeElement : topUpOpenButton;
            window.clearTimeout(modalCloseTimer);
            modal.hidden = false;
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('wallet-khqr-open');
            modalOpen = true;
            window.requestAnimationFrame(() => {
                if (modalOpen) {
                    modal.classList.add('is-open');
                }
            });
        };
        const closeModal = () => {
            if (!modalOpen) {
                return;
            }

            modalOpen = false;
            window.clearTimeout(modalCloseTimer);
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('wallet-khqr-open');
            modalCloseTimer = window.setTimeout(() => {
                if (!modalOpen) {
                    modal.hidden = true;
                }
            }, 200);
            if (modalReturnFocus instanceof HTMLElement && modalReturnFocus.isConnected) {
                modalReturnFocus.focus();
            }
        };
        const updateTransactionRow = (transaction) => {
            let row = transactionList.querySelector(`[data-wallet-transaction="${transaction.id}"]`);
            if (!row) {
                row = document.createElement('tr');
                row.dataset.walletTransaction = String(transaction.id);
                for (let index = 0; index < 5; index += 1) {
                    row.append(document.createElement('td'));
                }
                transactionList.querySelector('[data-wallet-empty]')?.remove();
                transactionList.prepend(row);
            }

            const cells = row.querySelectorAll('td');
            cells[0].className = 'whitespace-nowrap px-5 py-4 text-slate-500';
            cells[0].textContent = transaction.date ?? '';
            cells[1].className = 'px-5 py-4 font-medium text-slate-800';
            cells[1].textContent = transaction.description;
            cells[2].className = 'px-5 py-4';
            cells[2].replaceChildren();
            const typeBadge = document.createElement('span');
            typeBadge.className = `rounded-full px-2.5 py-1 text-xs font-semibold ${transaction.type === 'credit' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'}`;
            typeBadge.textContent = labels[transaction.type] ?? transaction.type;
            const statusBadge = document.createElement('span');
            statusBadge.className = 'ml-1 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600';
            statusBadge.textContent = labels[transaction.status] ?? transaction.status;
            cells[2].append(typeBadge, statusBadge);
            cells[3].className = `whitespace-nowrap px-5 py-4 text-right font-semibold ${transaction.type === 'credit' ? 'text-emerald-700' : 'text-slate-900'}`;
            cells[3].replaceChildren(document.createTextNode(`${transaction.type === 'credit' ? '+' : '−'}${formatUsd(transaction.amount_usd)}`));
            const converted = document.createElement('span');
            converted.className = 'mt-1 block text-xs font-normal text-slate-500';
            converted.textContent = formatKhr(transaction.amount_khr);
            cells[3].append(converted);
            cells[4].className = 'px-5 py-4 text-right';
            cells[4].replaceChildren();
            if (transaction.type === 'credit' && transaction.status === 'pending') {
                const checkButton = document.createElement('button');
                checkButton.type = 'button';
                checkButton.dataset.walletCheck = '';
                checkButton.dataset.transactionId = String(transaction.id);
                checkButton.className = 'whitespace-nowrap text-xs font-semibold text-orange-600 hover:text-orange-700';
                checkButton.textContent = labels.checkPayment;
                cells[4].append(checkButton);
            }
        };
        const checkTopUp = async (transactionId = currentTransactionId) => {
            if (!transactionId || checkInProgress) {
                return;
            }
            checkInProgress = true;
            try {
                const result = await window.AppAjax.request(form.dataset.checkUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ transaction_id: transactionId }),
                });
                if (result.paid) {
                    const isCurrentTransaction = Number(transactionId) === Number(currentTransactionId);
                    if (isCurrentTransaction) {
                        stopTimers();
                    }
                    balanceUsd.textContent = formatUsd(result.balance_usd);
                    balanceKhr.textContent = formatKhr(result.balance_khr);
                    updateTransactionRow(result.transaction);
                    if (isCurrentTransaction) {
                        status.textContent = labels.paymentReceived;
                        status.classList.add('text-emerald-700');
                        statusIndicator.hidden = true;
                        submitButton.disabled = false;
                    }
                    window.AppAjax.showToast(result.message);
                } else if (result.expired) {
                    if (Number(transactionId) === Number(currentTransactionId)) {
                        stopTimers();
                        status.textContent = result.message;
                        submitButton.disabled = false;
                    }
                } else if (Number(transactionId) === Number(currentTransactionId)) {
                    status.textContent = @js(__('shop.wallet_page.waiting'));
                }
            } catch (error) {
                if (Number(transactionId) === Number(currentTransactionId)) {
                    status.textContent = error.message;
                }
                window.AppAjax.showToast(error.message, 'error');
            } finally {
                checkInProgress = false;
            }
        };
        const startPolling = () => {
            stopTimers();
            const updateCountdown = () => {
                const secondsLeft = Math.max(0, Math.ceil((expiresAt * 1000 - Date.now()) / 1000));
                countdown.textContent = `${String(Math.floor(secondsLeft / 60)).padStart(2, '0')}:${String(secondsLeft % 60).padStart(2, '0')}`;
                if (secondsLeft === 0) {
                    window.clearInterval(countdownTimer);
                    countdownTimer = null;
                    status.textContent = labels.qrExpiredChecking;
                }
            };
            updateCountdown();
            countdownTimer = window.setInterval(updateCountdown, 1000);
            pollingTimer = window.setInterval(() => checkTopUp(), 3000);
            checkTopUp();
        };

        topUpOpenButton.addEventListener('click', openModal);
        document.querySelector('[data-wallet-topup-close]').addEventListener('click', () => {
            closeModal();
        });
        topUpCancelButton.addEventListener('click', closeModal);
        modalBackdrop.addEventListener('click', closeModal);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modalOpen) {
                closeModal();
            }
        });
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            submitButton.disabled = true;
            qrPanel.hidden = true;
            downloadButton.disabled = true;
            qrTarget.replaceChildren();
            statusIndicator.hidden = false;
            status.textContent = labels.generatingQr;
            status.classList.remove('text-emerald-700');
            try {
                const result = await window.AppAjax.request(form.dataset.generateUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ amount: form.elements.namedItem('amount').value }),
                });
                window.AppAjax.showToast(result.message);
                if (!window.QRCode) {
                    throw new Error(labels.qrGeneratorUnavailable);
                }
                currentTransactionId = result.transaction_id;
                expiresAt = Number(result.expires_at);
                qrTarget.replaceChildren();
                new window.QRCode(qrTarget, {
                    text: result.qr,
                    width: 280,
                    height: 280,
                    colorDark: '#111827',
                    colorLight: '#ffffff',
                    correctLevel: window.QRCode.CorrectLevel.H,
                });
                qrAmount.textContent = result.currency === 'KHR'
                    ? `${formatKhr(result.payment_amount)} (${formatUsd(result.amount_usd)} ${labels.walletCredit})`
                    : `${formatUsd(result.payment_amount)} ${labels.walletCredit}`;
                qrPanel.hidden = false;
                updateTransactionRow(result.transaction);
                status.textContent = labels.waitingForPayment;
                downloadButton.disabled = false;
                startPolling();
            } catch (error) {
                status.textContent = error.message;
                window.AppAjax.showToast(error.message, 'error');
                submitButton.disabled = false;
            }
        });
        downloadButton.addEventListener('click', () => {
            const canvas = qrTarget.querySelector('canvas');
            const image = qrTarget.querySelector('img');
            const imageUrl = canvas?.toDataURL('image/png')
                ?? (image?.src.startsWith('data:image/') ? image.src : null);
            if (!imageUrl) {
                status.textContent = labels.qrNotReady;
                return;
            }

            const link = document.createElement('a');
            link.href = imageUrl;
            link.download = 'wallet-top-up-khqr.png';
            document.body.append(link);
            link.click();
            link.remove();
        });
        transactionList.addEventListener('click', (event) => {
            const checkButton = event.target.closest('[data-wallet-check]');
            if (!checkButton || checkButton.disabled) {
                return;
            }
            checkButton.disabled = true;
            checkTopUp(checkButton.dataset.transactionId).finally(() => {
                if (checkButton.isConnected) {
                    checkButton.disabled = false;
                }
            });
        });
    });
</script>
@endsection
