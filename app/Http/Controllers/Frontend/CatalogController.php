<?php

namespace App\Http\Controllers\Frontend;

use App\Events\ProductViewed;
use App\Events\SearchPerformed;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductView;
use App\Models\Review;
use App\Models\UserFollow;
use App\Services\BusinessEventRecorder;
use App\Services\ConsentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function show(
        Request $request,
        Product $product,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): View {
        $product->load(['category', 'variants']);
        abort_unless($product->is_active, 404);
        if ($user = $request->user()) {
            $userId = (int) $user->getAuthIdentifier();
            if ($consentService->allowsUser($user, 'personalization', 'web')) {
                DB::transaction(function () use ($product, $userId): void {
                    ProductView::query()->upsert(
                        [[
                            'user_id' => $userId,
                            'product_id' => $product->getKey(),
                            'viewed_at' => now(),
                        ]],
                        ['user_id', 'product_id'],
                        ['viewed_at'],
                    );
                    $latestViewIds = ProductView::query()
                        ->where('user_id', $userId)
                        ->orderByDesc('viewed_at')
                        ->orderByDesc('id')
                        ->limit(30)
                        ->pluck('id');
                    if ($latestViewIds->isNotEmpty()) {
                        ProductView::query()
                            ->where('user_id', $userId)
                            ->whereNotIn('id', $latestViewIds)
                            ->delete();
                    }
                }, attempts: 3);
            }
        }
        $events->record($request, 'ContentViewed', 'product', $product->getKey(), 'web');
        if ($consentService->allows($request, 'analytics', 'web')) {
            event(new ProductViewed(
                (string) Str::uuid(),
                $request->user() === null ? null : (int) $request->user()->getAuthIdentifier(),
                $product->id,
                now()->toISOString(),
                session()->getId(),
            ));
        }

        $storedImages = DB::table('product_images')
            ->where('product_id', $product->id)
            ->orderByDesc('is_primary')
            ->orderBy('image_id')
            ->pluck('image_url')
            ->filter()
            ->values()
            ->all();
        $isWomenProduct = $product->category?->gender === 'women';
        $fallbackImages = $isWomenProduct
            ? [
                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1551163943-3f6a855d1153?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=1200&q=85',
            ]
            : [
                'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=1200&q=85',
                'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=1200&q=85',
            ];
        $coverImage = $storedImages[0] ?? ($product->image ?: $fallbackImages[0]);
        $productImages = [
            str_starts_with($coverImage, 'http') ? $coverImage : asset('storage/'.$coverImage),
        ];
        $variants = $product->variants->map(fn ($variant): array => [
            'id' => $variant->id,
            'size' => $variant->size,
            'color' => $variant->color,
            'stock' => $variant->availableStock(),
            'image_url' => filled($variant->image_url)
                ? (str_starts_with($variant->image_url, 'http') ? $variant->image_url : asset('storage/'.$variant->image_url))
                : null,
        ])->values()->all();
        $variantCollection = collect($variants);
        $initialVariant = $variantCollection->first(fn (array $variant): bool => $variant['stock'] > 0)
            ?? $variantCollection->first();
        $colors = $variantCollection->pluck('color')->filter()->unique()->values()->all();
        $sizes = $variantCollection->pluck('size')->filter()->unique()->values()->all();
        $reviews = Review::query()
            ->where('product_id', $product->id)
            ->where('status', 'approved')
            ->with('user')
            ->latest()
            ->take(5)
            ->get();
        $averageRating = (float) Review::query()
            ->where('product_id', $product->id)
            ->where('status', 'approved')
            ->avg('rating');
        $relatedProducts = Product::query()
            ->with(['category', 'variants'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('gender', $product->gender)
            ->where('product_id', '!=', $product->getKey())
            ->latest()
            ->take(4)
            ->get();
        $requestUserId = auth()->id();
        $isWishlisted = false;
        if ($requestUserId !== null) {
            $isWishlisted = DB::table('wishlists')->where('user_id', $requestUserId)->where('product_id', $product->getKey())->exists();
        } else {
            $isWishlisted = in_array((int) $product->getKey(), array_map('intval', session('wishlist', [])), true);
        }

        return view('frontend.product.show', [
            'product' => $product,
            'productImages' => $productImages,
            'variants' => $variants,
            'colors' => $colors ?: ($product->colors ?? []),
            'sizes' => $sizes ?: ($product->sizes ?? []),
            'initialColor' => $initialVariant['color'] ?? null,
            'initialSize' => $initialVariant['size'] ?? null,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
            'reviewCount' => Review::query()->where('product_id', $product->id)->where('status', 'approved')->count(),
            'relatedProducts' => $relatedProducts,
            'isWishlisted' => $isWishlisted,
        ]);
    }

    public function index(
        Request $request,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): View|JsonResponse {
        $validated = $request->validate([
            'gender' => ['nullable', 'in:men,women,unisex'],
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'size' => ['nullable', 'array'],
            'size.*' => ['string', 'max:20'],
            'color' => ['nullable', 'array'],
            'color.*' => ['string', 'max:40'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:price_low,price_high'],
        ]);
        $sizes = array_filter((array) ($validated['size'] ?? []));
        $colors = array_filter((array) ($validated['color'] ?? []));
        $products = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->when(\in_array($request->input('gender'), ['men', 'women', 'unisex'], true), fn ($query) => $query->whereHas('category', fn ($category) => $category->where('gender', $request->input('gender'))))
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search')->toString().'%'))
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas('category', function ($category) use ($request): void {
                    $category->where('slug', $request->string('category')->toString());
                });
            })
            ->when($sizes !== [], fn ($query) => $query->whereHas('variants', fn ($variant) => $variant->whereIn('size', $sizes)))
            ->when($colors !== [], fn ($query) => $query->whereHas('variants', fn ($variant) => $variant->whereIn('color', $colors)))
            ->when($request->filled('min_price'), fn ($query) => $query->where('price', '>=', $request->float('min_price')))
            ->when($request->filled('max_price'), fn ($query) => $query->where('price', '<=', $request->float('max_price')))
            ->when($request->input('sort') === 'price_low', fn ($query) => $query->orderBy('price')->orderByDesc('product_id'))
            ->when($request->input('sort') === 'price_high', fn ($query) => $query->orderByDesc('price')->orderByDesc('product_id'))
            ->when(! $request->filled('sort'), fn ($query) => $query->latest('created_at')->orderByDesc('product_id'));
        $categories = Category::query()
            ->where('is_active', true)
            ->when(\in_array($validated['gender'] ?? null, ['men', 'women', 'unisex'], true), fn ($query) => $query->where('gender', $validated['gender']))
            ->orderBy('gender')
            ->orderBy('category_id')
            ->get()
            ->unique(fn (Category $category): string => strtolower((string) $category->gender).'|'.strtolower(trim((string) $category->name)))
            ->values();
        $menCategories = $categories->where('gender', 'men')->values();
        $womenCategories = $categories->where('gender', 'women')->values();
        $data = [
            'products' => $products->paginate(24)->withQueryString(),
            'categories' => $categories,
            'menCategories' => $menCategories,
            'womenCategories' => $womenCategories,
        ];

        if ($request->filled('search')) {
            $events->record($request, 'SearchPerformed', null, null, 'web');
        }
        if ($request->filled('search') && $consentService->allows($request, 'analytics', 'web')) {
            event(new SearchPerformed(
                (string) Str::uuid(),
                auth()->id(),
                $request->string('search')->toString(),
                now()->toISOString(),
                $request->session()->getId(),
            ));
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'html' => view('frontend.catalog._results', ['products' => $data['products']])->render(),
                'message' => 'Products updated.',
            ]);
        }

        $followedCategoryIds = [];
        if (($user = $request->user()) && $consentService->allowsUser($user, 'personalization', 'web')) {
            $followedCategoryIds = UserFollow::query()
                ->where('user_id', $user->getAuthIdentifier())
                ->where('followable_type', 'category')
                ->pluck('followable_id')
                ->map(static fn (int|string $id): int => (int) $id)
                ->all();
        }

        return view('frontend.catalog.index', [
            ...$data,
            'followedCategoryIds' => $followedCategoryIds,
        ]);
    }
}
