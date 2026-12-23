<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderReturn extends Model
{
    protected $primaryKey = 'order_return_id';

    protected $fillable = ['order_id', 'user_id', 'reason', 'status', 'admin_note'];

    public function getIdAttribute(): ?int
    {
        return $this->getKey();
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
