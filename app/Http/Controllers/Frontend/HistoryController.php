<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $productViews = $request->user()->productViews()
            ->with('product.category', 'product.variants')
            ->whereHas('product', static function (Builder $query): void {
                $query->where('is_active', true);
            })
            ->orderByDesc('viewed_at')
            ->orderByDesc('id')
            ->take(30)
            ->get();

        return view('frontend.profile.history', ['productViews' => $productViews]);
    }

    public function destroy(Request $request, Product $product): JsonResponse
    {
        $removed = $request->user()->productViews()
            ->where('product_id', $product->getKey())
            ->delete();

        return response()->json([
            'success' => true,
            'removed' => $removed > 0,
            'message' => $removed > 0 ? 'Product removed from history.' : 'Product was not in your history.',
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $request->user()->productViews()->delete();

        return response()->json(['success' => true, 'message' => 'Viewing history cleared.']);
    }
}
