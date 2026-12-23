<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:80', 'regex:/\S/'],
        ]);
        $term = '%'.trim($validated['q']).'%';
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where(function ($query) use ($term): void {
                $query->where('name', 'like', $term)
                    ->orWhere('product_name', 'like', $term);
            })
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return response()->json([
            'products' => $products->map(fn (Product $product): array => [
                'id' => $product->getKey(),
                'name' => $product->name,
                'price' => $product->effectivePrice(),
                'image' => $product->image
                    ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image))
                    : null,
                'gender' => $product->category?->gender ?? $product->gender,
                'url' => route('products.show', $product),
            ]),
        ]);
    }
}
