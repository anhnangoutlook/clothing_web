<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Variant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShoppingCart
{
    public function lines(): array
    {
        $cart = session('cart', []);
        $validCart = [];
        $productIds = [];
        foreach ($cart as $key => $quantity) {
            if (preg_match('/^\d+:\d+$/', (string) $key)) {
                [$productId] = array_map('intval', explode(':', (string) $key));
                $productIds[] = $productId;
            }
        }
        $products = Product::with(['category', 'variants'])->whereKey(array_unique($productIds))->get()->keyBy('id');
        $lines = [];
        foreach ($cart as $key => $quantity) {
            if (! preg_match('/^\d+:\d+$/', (string) $key)) {
                continue;
            }
            [$productId, $variantId] = array_pad(explode(':', $key), 2, '0');
            $product = $products->get((int) $productId);
            if (! $product) {
                continue;
            }
            $variant = $variantId !== '0' ? $product->variants->firstWhere('id', (int) $variantId) : null;
            if ($variantId !== '0' && ! $variant) {
                continue;
            }
            $safeQuantity = max(1, min((int) $quantity, 20));
            $available = $variant ? min((int) $variant->availableStock(), (int) $product->availableStock()) : (int) $product->availableStock();
            $safeQuantity = min($safeQuantity, max(0, $available));
            if ($safeQuantity < 1) {
                continue;
            }
            $validCart[(string) $key] = $safeQuantity;
            $price = max(0, (float) ($variant?->price ?? $product->effectivePrice()));
            $lines[] = [
                'key' => $key,
                'product' => $product,
                'variant' => $variant,
                'quantity' => $safeQuantity,
                'price' => $price,
                'total' => $price * $safeQuantity,
                'available' => $available,
            ];
        }
        if ($validCart !== $cart) {
            session(['cart' => $validCart]);
        }

        return $lines;
    }

    public function subtotal(): float
    {
        return array_sum(array_column($this->lines(), 'total'));
    }

    public function add(Product $product, ?Variant $variant, int $quantity = 1): void
    {
        DB::transaction(function () use ($product, $variant, $quantity): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->getKey());
            abort_if($variant && $variant->product_id !== $lockedProduct->id, 404);
            if (! $variant && $lockedProduct->variants()->exists()) {
                throw ValidationException::withMessages(['variant_id' => 'Choose a size and color before adding this product.']);
            }
            $lockedVariant = $variant === null
                ? null
                : Variant::query()->where('product_id', $lockedProduct->id)->lockForUpdate()->findOrFail($variant->getKey());
            $cart = session('cart', []);
            $key = $lockedProduct->id.':'.($lockedVariant?->id ?? 0);
            $requested = (int) ($cart[$key] ?? 0) + $quantity;
            $available = $lockedVariant
                ? min((int) $lockedVariant->availableStock(), (int) $lockedProduct->availableStock())
                : (int) $lockedProduct->availableStock();
            if ($requested > $available) {
                throw ValidationException::withMessages(['quantity' => 'The requested quantity is not available in stock.']);
            }
            $cart[$key] = $requested;
            session(['cart' => $cart]);
            $this->persistItem($key, $requested);
        }, attempts: 3);
    }

    public function setQuantity(string $key, int $quantity): void
    {
        if (! preg_match('/^\d+:\d+$/', $key)) {
            abort(404);
        }
        $cart = session('cart', []);
        if (! array_key_exists($key, $cart)) {
            abort(404);
        }
        if ($quantity < 1) {
            $this->remove($key);

            return;
        }
        [$productId, $variantId] = array_map('intval', explode(':', $key));
        DB::transaction(function () use ($key, $quantity, $cart, $productId, $variantId): void {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);
            $variant = $variantId
                ? Variant::query()->where('product_id', $product->id)->lockForUpdate()->findOrFail($variantId)
                : null;
            $available = $variant
                ? min((int) $variant->availableStock(), (int) $product->availableStock())
                : (int) $product->availableStock();
            if ($quantity > $available) {
                throw ValidationException::withMessages(['quantity' => 'The requested quantity is not available in stock.']);
            }
            $cart[$key] = $quantity;
            session(['cart' => $cart]);
            $this->persistItem($key, $quantity);
        }, attempts: 3);
    }

    public function remove(string $key): void
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);
        if (auth()->check()) {
            [$productId, $variantId] = array_map('intval', explode(':', $key));
            DB::table('cart_items')
                ->where('user_id', auth()->id())
                ->where('product_id', $productId)
                ->where('variant_key', $variantId)
                ->delete();
        }
    }

    public function clear(): void
    {
        session()->forget('cart');
        if (auth()->check()) {
            $userId = (int) auth()->id();
            DB::table('cart_items')->where('user_id', $userId)->delete();
        }
    }

    public function syncWithDatabase(): void
    {
        if (! auth()->check()) {
            return;
        }

        $userId = (int) auth()->id();
        if ((int) session('_cart_synced_user_id', 0) === $userId) {
            return;
        }

        $guestCart = session('cart', []);
        $cartId = $this->cartId($userId);
        $databaseCart = DB::table('cart_items')
            ->where('user_id', $userId)
            ->get();

        $mergedCart = [];
        foreach ($databaseCart as $item) {
            $productId = (int) $item->product_id;
            $candidateVariantId = (int) ($item->variant_key ?: $item->variant_id ?: 0);
            [$variantKey, $variantId, $productExists] = $this->resolveVariant($productId, $candidateVariantId);
            if (! $productExists) {
                DB::table('cart_items')->where('cart_item_id', $item->cart_item_id)->delete();

                continue;
            }
            if ($candidateVariantId > 0 && $variantId === null) {
                DB::table('cart_items')->where('cart_item_id', $item->cart_item_id)->delete();

                continue;
            }
            $key = $productId.':'.$variantKey;
            $mergedCart[$key] = (int) $item->quantity;
        }
        foreach ($guestCart as $key => $quantity) {
            if (! preg_match('/^\d+:\d+$/', (string) $key)) {
                continue;
            }
            [$productId, $candidateVariantId] = array_map('intval', explode(':', (string) $key));
            [$variantKey, $variantId, $productExists] = $this->resolveVariant($productId, $candidateVariantId);
            if (! $productExists) {
                continue;
            }
            $normalizedKey = $productId.':'.$variantKey;
            $mergedCart[$normalizedKey] = min(20, (int) ($mergedCart[$normalizedKey] ?? 0) + (int) $quantity);
        }

        $safeMergedCart = [];
        foreach ($mergedCart as $key => $quantity) {
            [$productId, $variantId] = array_map('intval', explode(':', $key));
            [$variantKey, $resolvedVariantId, $productExists] = $this->resolveVariant($productId, $variantId);
            if (! $productExists) {
                continue;
            }
            $product = Product::query()->with('variants')->find($productId);
            if ($product === null) {
                continue;
            }
            $variant = $resolvedVariantId === null
                ? null
                : $product->variants->firstWhere('id', $resolvedVariantId);
            $available = $variant
                ? min((int) $variant->availableStock(), (int) $product->availableStock())
                : (int) $product->availableStock();
            $safeQuantity = min(20, max(0, (int) $quantity), max(0, $available));
            if ($safeQuantity < 1) {
                continue;
            }
            $safeMergedCart[$productId.':'.$variantKey] = $safeQuantity;
        }
        $mergedCart = $safeMergedCart;
        session(['cart' => $mergedCart, '_cart_synced_user_id' => $userId]);

        DB::table('cart_items')->where('user_id', $userId)->delete();
        foreach ($mergedCart as $key => $quantity) {
            [$productId, $variantId] = array_map('intval', explode(':', $key));
            [$variantKey, $resolvedVariantId, $productExists] = $this->resolveVariant($productId, $variantId);
            if (! $productExists) {
                continue;
            }
            DB::table('cart_items')->updateOrInsert([
                'cart_id' => $cartId,
                'user_id' => $userId,
                'product_id' => $productId,
                'variant_key' => $variantKey,
            ], [
                'variant_id' => $resolvedVariantId,
                'quantity' => $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function persistItem(string $key, int $quantity): void
    {
        if (! auth()->check()) {
            return;
        }

        [$productId, $variantId] = array_map('intval', explode(':', $key));
        [$variantKey, $resolvedVariantId, $productExists] = $this->resolveVariant($productId, $variantId);
        if (! $productExists) {
            return;
        }
        $userId = (int) auth()->id();
        $cartId = $this->cartId($userId);

        DB::transaction(function () use ($cartId, $userId, $productId, $variantKey, $resolvedVariantId, $quantity): void {
            DB::table('cart_items')
                ->where('cart_id', $cartId)
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('variant_key', $variantKey)
                ->lockForUpdate()
                ->get();
            DB::table('cart_items')->updateOrInsert([
                'cart_id' => $cartId,
                'user_id' => $userId,
                'product_id' => $productId,
                'variant_key' => $variantKey,
            ], [
                'variant_id' => $resolvedVariantId,
                'quantity' => $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }, attempts: 3);
    }

    private function resolveVariant(int $productId, int $variantId): array
    {
        if (! Product::query()->whereKey($productId)->exists()) {
            return [0, null, false];
        }
        if ($variantId < 1) {
            return [0, null, true];
        }
        $validVariant = Variant::query()
            ->where('variant_id', $variantId)
            ->where('product_id', $productId)
            ->exists();

        return $validVariant ? [$variantId, $variantId, true] : [0, null, true];
    }

    private function cartId(int $userId): int
    {
        $cartId = DB::table('cart')->where('user_id', $userId)->value('cart_id');
        if ($cartId !== null) {
            return (int) $cartId;
        }

        return (int) DB::table('cart')->insertGetId([
            'user_id' => $userId,
            'created_at' => now(),
        ], 'cart_id');
    }
}
