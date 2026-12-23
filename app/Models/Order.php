<?php

namespace App\Models;

use App\Jobs\SendTelegramOrderPreparationAlert;
use App\Services\CreatorRewardService;
use App\Services\GrowthExperimentAssigner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class Order extends Model
{
    use HasFactory;

    protected $primaryKey = 'order_id';

    protected $fillable = [
        'user_id', 'address_id', 'created_by_staff_id', 'order_type', 'order_number', 'transaction_id', 'idempotency_key', 'status', 'payment_method', 'payment_status', 'payment_slip', 'payment_verified_at', 'khqr_md5', 'payment_service_intent_id', 'payment_currency', 'payment_amount_minor', 'coupon_code', 'discount_amount',
        'stripe_checkout_session_id', 'stripe_checkout_url', 'stripe_payment_intent_id', 'reservation_expires_at',
        'subtotal', 'tax', 'delivery_fee', 'total', 'total_amount', 'shipping_name', 'shipping_phone', 'shipping_address',
        'shipping_lat', 'shipping_lng', 'courier_name', 'tracking_number', 'paid_at', 'preparing_at', 'shipped_at', 'completed_at',
        'delivery_attempt_count',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'payment_amount_minor' => 'integer',
            'reservation_expires_at' => 'datetime',
            'payment_verified_at' => 'datetime',
            'telegram_notified_at' => 'datetime',
            'paid_at' => 'datetime',
            'preparing_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
            'shipping_lat' => 'decimal:7',
            'shipping_lng' => 'decimal:7',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            $order->recordLifecycleTimestamps(true);
        });

        static::updating(function (Order $order): void {
            $order->recordLifecycleTimestamps(false);
        });

        static::created(function (Order $order): void {
            $order->statusHistories()->create(['status' => $order->status]);

            if ($order->payment_status === 'paid') {
                self::dispatchTelegramPreparationAlert($order);
            }
        });

        static::updated(function (Order $order): void {
            if ($order->wasChanged('status')) {
                $order->statusHistories()->create(['status' => $order->status]);
            }
            if ($order->wasChanged(['status', 'payment_status'])) {
                app(CreatorRewardService::class)->refreshForOrder($order);
                app(GrowthExperimentAssigner::class)->completeOrder($order);
            }
            if ($order->wasChanged('payment_status') && $order->payment_status === 'paid') {
                self::dispatchTelegramPreparationAlert($order);
            }
        });
    }

    private static function dispatchTelegramPreparationAlert(Order $order): void
    {
        if (! config('services.telegram.notify_enabled')) {
            return;
        }

        $orderId = (int) $order->getKey();

        DB::afterCommit(static function () use ($orderId): void {
            try {
                SendTelegramOrderPreparationAlert::dispatch($orderId);
            } catch (Throwable $exception) {
                Log::error('Could not queue the Telegram order preparation notification.', [
                    'order_id' => $orderId,
                    'error_type' => $exception::class,
                ]);
            }
        });
    }

    private function recordLifecycleTimestamps(bool $isCreating): void
    {
        $statusChanged = $isCreating || $this->isDirty('status');
        $paymentStatusChanged = $isCreating || $this->isDirty('payment_status');
        $hasReachedPaid = $this->status === 'paid' || $this->payment_status === 'paid';
        $paymentStatusBecamePaid = $paymentStatusChanged && $this->payment_status === 'paid';
        $statusBecamePaid = $statusChanged && $this->status === 'paid';
        $hasPaidTransition = $paymentStatusBecamePaid || $statusBecamePaid;
        $statusOrPaymentChanged = $statusChanged || $paymentStatusChanged;
        $shouldInitializePaidAt = $statusOrPaymentChanged && $hasReachedPaid && $this->getAttribute('paid_at') === null;

        if ($hasPaidTransition || $shouldInitializePaidAt) {
            $this->setAttribute('paid_at', now());
        }

        $statusTimestamps = [
            'preparing' => 'preparing_at',
            'shipped' => 'shipped_at',
            'completed' => 'completed_at',
        ];
        $timestampColumn = $statusTimestamps[$this->status] ?? null;

        if ($statusChanged && $timestampColumn !== null) {
            $this->setAttribute($timestampColumn, now());
        }
    }

    public function getIdAttribute(): ?int
    {
        return $this->getKey();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function inventoryReservations(): HasMany
    {
        return $this->hasMany(InventoryReservation::class, 'order_id', 'order_id');
    }

    public function returnRequests(): HasMany
    {
        return $this->hasMany(ReturnRequest::class, 'order_id', 'order_id');
    }

    public function orderReturns(): HasMany
    {
        return $this->hasMany(OrderReturn::class, 'order_id', 'order_id');
    }

    public function refundRequests(): HasMany
    {
        return $this->hasMany(RefundRequest::class, 'order_id', 'order_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class, 'order_id', 'order_id');
    }

    public function deliveryExceptions(): HasMany
    {
        return $this->hasMany(DeliveryException::class, 'order_id', 'order_id');
    }

    public function creatorReward(): HasOne
    {
        return $this->hasOne(CreatorReward::class, 'order_id', 'order_id');
    }
}
