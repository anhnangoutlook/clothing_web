<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Services\BusinessEventRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $productIds = DB::table('wishlists')
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->orderByDesc('created_at')
            ->pluck('product_id');
        $productsById = Product::query()
            ->with(['category', 'variants'])
            ->where('is_active', true)
            ->whereIn('product_id', $productIds)
            ->get()
            ->keyBy('product_id');
        $products = $productIds
            ->map(fn (int|string $productId): ?Product => $productsById->get((int) $productId))
            ->filter(fn (?Product $product): bool => $product !== null)
            ->values();

        return view('frontend.profile.favorites', ['products' => $products]);
    }

    public function toggle(Request $request, Product $product, BusinessEventRecorder $events): JsonResponse
    {
        abort_unless($product->is_active, 404);
        $user = $request->user();

        if ($user !== null) {
            $wishlisted = DB::transaction(function () use ($user, $product): bool {
                User::query()->lockForUpdate()->findOrFail($user->getKey());
                $wishlist = DB::table('wishlists')
                    ->where('user_id', $user->getKey())
                    ->where('product_id', $product->getKey());

                if ($wishlist->exists()) {
                    $wishlist->delete();

                    return false;
                }

                DB::table('wishlists')->insert([
                    'user_id' => $user->getKey(),
                    'product_id' => $product->getKey(),
                    'created_at' => now(),
                ]);

                return true;
            });
        } else {
            $wishlist = array_values(array_unique(array_map('intval', session('wishlist', []))));
            $wishlisted = ! in_array((int) $product->getKey(), $wishlist, true);

            if ($wishlisted) {
                $wishlist[] = (int) $product->getKey();
            } else {
                $wishlist = array_values(array_diff($wishlist, [(int) $product->getKey()]));
            }

            $request->session()->put('wishlist', $wishlist);
        }

        if ($wishlisted) {
            $events->record($request, 'ContentSaved', 'product', $product->getKey(), 'web');
        }

        return response()->json([
            'success' => true,
            'wishlisted' => $wishlisted,
            'message' => $wishlisted ? 'Added to your wishlist.' : 'Removed from your wishlist.',
        ]);
    }
}
