<?php

namespace App\Models;

use App\Services\CatalogCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'category_id';

    protected static function booted(): void
    {
        static::saved(fn () => DB::afterCommit(fn () => app(CatalogCache::class)->invalidate()));
        static::deleted(fn () => DB::afterCommit(fn () => app(CatalogCache::class)->invalidate()));
    }

    protected $fillable = ['category_name', 'name', 'description', 'slug', 'gender', 'image', 'image_url', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getIdAttribute(): ?int
    {
        return $this->getKey();
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['name'] ?? $this->attributes['category_name'] ?? null;
    }

    public function setNameAttribute(?string $value): void
    {
        $this->attributes['name'] = $value;
        $this->attributes['category_name'] = $value;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id', 'category_id');
    }
}
