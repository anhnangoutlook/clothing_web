<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryException extends Model
{
    protected $primaryKey = 'delivery_exception_id';

    protected $fillable = [
        'order_id',
        'refund_request_id',
        'reason',
        'status',
        'priority',
        'description',
        'resolution_type',
        'resolution_status',
        'qc_status',
        'approved_by',
        'resolved_by',
        'idempotency_key',
        'refund_amount',
        'replacement_quantity',
        'restocked_quantity',
        'replacement_tracking_number',
        'approved_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'refund_amount' => 'decimal:2',
            'replacement_quantity' => 'integer',
            'restocked_quantity' => 'integer',
            'approved_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function refundRequest(): BelongsTo
    {
        return $this->belongsTo(RefundRequest::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by', 'user_id');
    }
}
