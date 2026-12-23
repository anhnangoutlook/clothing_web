<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'role',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'ip_address',
        'detail',
        'model_type',
        'model_id',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'details' => 'array',
        ];
    }

    public static function record(string $action, string $description, ?Model $subject = null): void
    {
        $actor = auth()->user();
        $subjectType = $subject?->getMorphClass();
        $subjectId = $subject?->getKey();

        static::query()->create([
            'user_id' => $actor?->getAuthIdentifier(),
            'role' => $actor?->getAttribute('role'),
            'action' => $action,
            'description' => $description,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'ip_address' => request()->ip(),
            'detail' => $description,
            'model_type' => $subjectType,
            'model_id' => $subjectId,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
