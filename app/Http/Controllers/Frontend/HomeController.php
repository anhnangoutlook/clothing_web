<?php

namespace App\Http\Controllers\Frontend;

use App\Events\SearchPerformed;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Journal;
use App\Models\Product;
use App\Services\BusinessEventRecorder;
use App\Services\ConsentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(
        Request $request,
        ConsentService $consentService,
        BusinessEventRecorder $events,
    ): View|JsonResponse {
        $validated = $request->validate([
            'gender' => ['nullable', 'in:men,women,unisex'],
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'sort' => ['nullable', 'in:price_low,price_high'],
        ]);
        $products = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->when(isset($validated['gender']), fn ($query) => $query->whereHas('category', fn ($category) => $category->where('gender', $validated['gender'])))
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search')->toString().'%'))
            ->when(isset($validated['category']), fn ($query) => $query->whereHas('category', fn ($category) => $category->where('slug', $validated['category'])))
            ->when(($validated['sort'] ?? null) === 'price_low', fn ($query) => $query->orderBy('price')->orderByDesc('product_id'))
            ->when(($validated['sort'] ?? null) === 'price_high', fn ($query) => $query->orderByDesc('price')->orderByDesc('product_id'))
            ->when(! isset($validated['sort']), fn ($query) => $query->latest('created_at')->orderByDesc('product_id'))
            ->take(18)
            ->get();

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

        $data = [
            'products' => $products,
            'menCategories' => Category::where('gender', 'men')->where('is_active', true)->withCount('products')->orderBy('category_id')->get()->unique(fn (Category $category): string => 'men|'.strtolower(trim((string) $category->name)))->values(),
            'womenCategories' => Category::where('gender', 'women')->where('is_active', true)->withCount('products')->orderBy('category_id')->get()->unique(fn (Category $category): string => 'women|'.strtolower(trim((string) $category->name)))->values(),
            'banners' => Banner::where('is_active', true)->orderBy('sort_order')->orderBy('banner_id')->take(3)->get(),
            'journalPosts' => Journal::where('is_active', true)->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))->orderByDesc('published_at')->orderByDesc('journal_id')->take(3)->get(),
        ];

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'html' => view('frontend.home._collection-products', ['products' => $products])->render(),
                'message' => 'Products updated.',
            ]);
        }

        $data['flashSaleProducts'] = Product::query()
            ->where('is_active', true)
            ->where('discount_enabled', true)
            ->where('flash_sale_price', '>', 0)
            ->whereColumn('flash_sale_price', '<', 'price')
            ->where('flash_sale_ends_at', '>', now())
            ->with(['category', 'variants'])
            ->orderBy('flash_sale_ends_at')
            ->take(6)
            ->get();

        return view('frontend.home.index', $data);
    }
}
