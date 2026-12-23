<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CatalogCache
{
    public function remember(string $key, callable $callback): mixed
    {
        $version = Cache::add('catalog:cache-version', 1) ? 1 : Cache::get('catalog:cache-version', 1);

        return Cache::flexible('catalog:v'.$version.':'.$key, [60, 300], $callback);
    }

    public function invalidate(): void
    {
        Cache::add('catalog:cache-version', 1);
        Cache::increment('catalog:cache-version');
    }
}
