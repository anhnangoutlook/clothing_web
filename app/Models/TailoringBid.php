<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TailoringBid extends Model
{
    use HasFactory;

    protected $fillable = [
        'custom_clothing_request_id',
        'user_id',
        'amount',
        'currency',
        'proposal',
        'status',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function customClothingRequest(): BelongsTo
    {
        return $this->belongsTo(CustomClothingRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
