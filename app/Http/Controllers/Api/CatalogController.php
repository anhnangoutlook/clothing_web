<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with(['category', 'variants'])
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->orderByDesc('product_id')
            ->paginate(24);

        return ProductResource::collection($products);
    }
}
