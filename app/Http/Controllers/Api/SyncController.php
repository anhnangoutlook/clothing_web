<?php

namespace App\Http\Controllers\Api;

use App\Events\CartChanged;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Variant;
use App\Services\BusinessEventRecorder;
use App\Services\ConsentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SyncController extends Controller
{
    public function store(
        Request $request,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): JsonResponse {
        $validated = $request->validate([
            'operations' => ['required', 'array', 'min:1', 'max:100'],
            'operations.*.operation_id' => ['required', 'uuid'],
            'operations.*.type' => ['required', Rule::in([
                'cart.add',
                'cart.set',
                'cart.remove',
                'wishlist.add',
                'wishlist.remove',
            ])],
            'operations.*.product_id' => ['required', 'integer', 'exists:products,product_id'],
            'operations.*.variant_id' => ['nullable', 'integer', 'exists:variants,variant_id'],
            'operations.*.quantity' => ['required_if:operations.*.type,cart.add,cart.set', 'nullable', 'integer', 'min:1', 'max:20'],
        ]);
        $userId = (int) $request->user()->getAuthIdentifier();
        $results = [];

        foreach ($validated['operations'] as $operation) {
            $results[] = DB::transaction(function () use ($operation, $userId, $consentService, $events, $request): array {
                $inserted = DB::table('client_sync_operations')->insertOrIgnore([
                    'user_id' => $userId,
                    'operation_id' => $operation['operation_id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($inserted === 0) {
                    $stored = DB::table('client_sync_operations')
                        ->where('user_id', $userId)
                        ->where('operation_id', $operation['operation_id'])
                        ->value('result');

                    return json_decode($stored, true, 512, JSON_THROW_ON_ERROR);
                }

                $result = $this->apply($userId, $operation, $request, $consentService, $events);
                DB::table('client_sync_operations')
                    ->where('user_id', $userId)
                    ->where('operation_id', $operation['operation_id'])
                    ->update(['result' => json_encode($result, JSON_THROW_ON_ERROR), 'updated_at' => now()]);

                return $result;
            });
        }

        return response()->json(['results' => $results]);
    }

    private function apply(
        int $userId,
        array $operation,
        Request $request,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): array {
        $productId = (int) $operation['product_id'];
        $variantId = isset($operation['variant_id']) ? (int) $operation['variant_id'] : null;
        $type = $operation['type'];
        $quantity = isset($operation['quantity']) ? (int) $operation['quantity'] : null;

        if (str_starts_with($type, 'cart.')) {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);
            $variant = $variantId === null
                ? null
                : Variant::query()->where('product_id', $productId)->lockForUpdate()->findOrFail($variantId);

            if ($variant === null && $product->variants()->exists()) {
                throw ValidationException::withMessages(['variant_id' => 'A valid product variant is required.']);
            }

            $variantKey = $variant?->id ?? 0;
            $cartId = DB::table('cart')->where('user_id', $userId)->value('cart_id');
            if ($cartId === null) {
                $cartId = DB::table('cart')->insertGetId(['user_id' => $userId, 'created_at' => now()], 'cart_id');
            }
            $cartItem = DB::table('cart_items')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('variant_key', $variantKey);

            if ($type === 'cart.remove') {
                $cartItem->delete();
            } elseif ($type === 'cart.set') {
                $available = $variant ? min((int) $variant->stock, $product->stock) : $product->stock;
                if ($quantity > $available) {
                    throw ValidationException::withMessages(['quantity' => 'The requested quantity is not available in stock.']);
                }

                $cartItem->update(['quantity' => $quantity, 'updated_at' => now()]);
            } else {
                $currentQuantity = (int) (clone $cartItem)->value('quantity');
                $newQuantity = $currentQuantity + $quantity;
                $available = $variant ? min((int) $variant->stock, $product->stock) : $product->stock;
                if ($newQuantity > $available) {
                    throw ValidationException::withMessages(['quantity' => 'The requested quantity is not available in stock.']);
                }

                DB::table('cart_items')->updateOrInsert([
                    'cart_id' => $cartId,
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'variant_key' => $variantKey,
                ], [
                    'variant_id' => $variant?->id,
                    'quantity' => $newQuantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $user = User::query()->findOrFail($userId);
            $events->record($request, 'CartChanged', 'product', $productId, 'mobile', ['action' => $type]);
            if ($consentService->allowsUser($user, 'analytics', 'web')) {
                event(new CartChanged(
                    (string) Str::uuid(),
                    $userId,
                    $type,
                    $productId,
                    $type === 'cart.remove' ? 0 : ($quantity ?? 0),
                    now()->toISOString(),
                    null,
                ));
            }
        } elseif ($type === 'wishlist.add') {
            abort_unless(Product::query()->whereKey($productId)->exists(), 404);
            DB::table('wishlist_items')->insertOrIgnore([
                'user_id' => $userId,
                'product_id' => $productId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $events->record($request, 'ContentSaved', 'product', $productId, 'mobile');
        } else {
            DB::table('wishlist_items')->where('user_id', $userId)->where('product_id', $productId)->delete();
        }

        return [
            'operation_id' => $operation['operation_id'],
            'type' => $type,
            'product_id' => $productId,
            'quantity' => $quantity,
            'synced' => true,
        ];
    }
}
