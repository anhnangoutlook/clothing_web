<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\BakongKhqrService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function index(Request $request): View
    {
        $exchangeRate = $this->exchangeRate();

        return view('frontend.profile.wallet', [
            'walletBalance' => (float) $request->user()->wallet_balance,
            'walletBalanceKhr' => (int) round((float) $request->user()->wallet_balance * $exchangeRate),
            'exchangeRate' => $exchangeRate,
            'transactions' => $request->user()->walletTransactions()
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(20),
        ]);
    }

    public function generateTopUp(Request $request, BakongKhqrService $bakong): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:10000'],
        ]);
        $amountUsd = round((float) $validated['amount'], 2);
        $currency = session('currency', 'USD');
        abort_unless(in_array($currency, ['USD', 'KHR'], true), 422, 'The wallet currency is not supported.');

        $exchangeRate = $this->exchangeRate();
        $paymentAmount = $currency === 'KHR'
            ? round($amountUsd * $exchangeRate)
            : $amountUsd;
        $referenceId = (string) Str::uuid();
        $qr = $bakong->generateIndividualKhqr($paymentAmount, $currency, Str::upper(Str::random(20)));
        $expiresAt = now()->addMinutes(5);
        $transaction = $request->user()->walletTransactions()->create([
            'type' => 'credit',
            'amount' => number_format($amountUsd, 2, '.', ''),
            'description' => 'Wallet top-up via Bakong KHQR',
            'reference_id' => $referenceId,
            'status' => 'pending',
            'khqr_md5' => $qr['md5'],
            'expires_at' => $expiresAt,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Wallet top-up QR generated.',
            'transaction_id' => $transaction->getKey(),
            'qr' => $qr['qr'],
            'md5' => $qr['md5'],
            'currency' => $currency,
            'payment_amount' => $paymentAmount,
            'amount_usd' => number_format($amountUsd, 2, '.', ''),
            'expires_at' => $expiresAt->timestamp,
            'transaction' => $this->transactionPayload($transaction, $exchangeRate),
        ]);
    }

    public function checkTopUp(Request $request, BakongKhqrService $bakong): JsonResponse
    {
        $validated = $request->validate([
            'transaction_id' => ['required', 'integer', 'min:1'],
        ]);
        $user = $request->user();
        $transaction = $user->walletTransactions()
            ->whereKey($validated['transaction_id'])
            ->where('type', 'credit')
            ->firstOrFail();

        if ($transaction->status === 'completed') {
            return response()->json($this->confirmedTopUpPayload(
                $transaction,
                User::query()->findOrFail($user->getAuthIdentifier()),
            ));
        }

        abort_unless($transaction->status === 'pending' && is_string($transaction->khqr_md5), 409);

        $result = $bakong->checkTransactionByMd5($transaction->khqr_md5);
        if (! $result['paid']) {
            $expired = $transaction->expires_at !== null && $transaction->expires_at->isPast();

            return response()->json([
                'paid' => false,
                'expired' => $expired,
                'message' => $expired ? 'This wallet top-up QR has expired.' : $result['message'],
                'raw_code' => $result['raw_code'],
            ]);
        }

        $transactionId = (int) $transaction->getKey();
        $userId = (int) $user->getAuthIdentifier();
        $credited = DB::transaction(function () use ($transactionId, $userId): bool {
            $lockedTransaction = WalletTransaction::query()
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->findOrFail($transactionId);

            if ($lockedTransaction->status === 'completed') {
                return true;
            }
            if ($lockedTransaction->status !== 'pending') {
                return false;
            }

            $walletOwner = User::query()->whereKey($userId)->lockForUpdate()->firstOrFail();
            $balanceCents = (int) round((float) $walletOwner->wallet_balance * 100);
            $amountCents = (int) round((float) $lockedTransaction->amount * 100);
            $walletOwner->wallet_balance = number_format(($balanceCents + $amountCents) / 100, 2, '.', '');
            $walletOwner->save();
            $lockedTransaction->update([
                'status' => 'completed',
                'payment_verified_at' => now(),
            ]);

            return true;
        }, attempts: 3);

        if (! $credited) {
            return response()->json([
                'paid' => false,
                'expired' => true,
                'message' => 'This wallet top-up is no longer active.',
            ]);
        }

        return response()->json($this->confirmedTopUpPayload(
            WalletTransaction::query()->findOrFail($transactionId),
            User::query()->findOrFail($userId),
        ));
    }

    private function confirmedTopUpPayload(WalletTransaction $transaction, User $user): array
    {
        $exchangeRate = $this->exchangeRate();

        return [
            'success' => true,
            'paid' => true,
            'message' => 'Wallet top-up confirmed.',
            'balance_usd' => number_format((float) $user->wallet_balance, 2, '.', ''),
            'balance_khr' => (int) round((float) $user->wallet_balance * $exchangeRate),
            'transaction' => $this->transactionPayload($transaction, $exchangeRate),
        ];
    }

    private function transactionPayload(WalletTransaction $transaction, float $exchangeRate): array
    {
        return [
            'id' => $transaction->getKey(),
            'date' => $transaction->created_at?->format('M d, Y H:i'),
            'description' => $transaction->description,
            'type' => $transaction->type,
            'status' => $transaction->status,
            'amount_usd' => number_format((float) $transaction->amount, 2, '.', ''),
            'amount_khr' => (int) round((float) $transaction->amount * $exchangeRate),
        ];
    }

    private function exchangeRate(): float
    {
        $exchangeRate = (float) StoreSetting::query()
            ->where('key', 'currency_exchange_rate')
            ->value('value');

        return is_finite($exchangeRate) && $exchangeRate > 0 ? $exchangeRate : 4100;
    }
}
