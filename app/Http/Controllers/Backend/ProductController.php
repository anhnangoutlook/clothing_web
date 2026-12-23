<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'variants'])->when($request->filled('search'), function ($query) use ($request): void {
            $term = '%'.$request->string('search')->toString().'%';
            $query->where(fn ($builder) => $builder->where('name', 'like', $term)->orWhere('sku', 'like', $term));
        })->latest()->paginate(12)->withQueryString();

        return view('backend.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('backend.products.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $variants = $validated['variants'] ?? [];
        $galleryUrls = $validated['gallery_urls'] ?? [];
        $galleryImages = $validated['gallery_images'] ?? [];
        unset($validated['variants'], $validated['gallery_urls'], $validated['gallery_images'], $validated['sizes_text'], $validated['colors_text'], $validated['image_url']);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $request->string('image_url')->toString();
        }
        $validated['sizes'] = $this->splitValues($request->input('sizes_text'));
        $validated['colors'] = $this->splitValues($request->input('colors_text'));
        DB::transaction(function () use ($validated, $variants, $galleryUrls, $galleryImages): void {
            $product = Product::create($validated);
            $product->update(['slug' => (Str::slug((string) $product->name) ?: 'product').'-'.$product->getKey()]);
            $product->variants()->createMany($variants);
            if ($variants !== []) {
                $product->update(['stock' => array_sum(array_column($variants, 'stock'))]);
            }
            $this->syncGallery($product, $galleryUrls, $galleryImages);
            ActivityLog::record('product_created', 'Created product '.$product->name.' (SKU '.$product->sku.').', $product);
        });

        return to_route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('backend.products.edit', ['product' => $product->load(['variants', 'images']), 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validated($request, $product);
        $variants = $validated['variants'] ?? [];
        $galleryUrls = $validated['gallery_urls'] ?? [];
        $galleryImages = $validated['gallery_images'] ?? [];
        unset($validated['variants'], $validated['gallery_urls'], $validated['gallery_images'], $validated['sizes_text'], $validated['colors_text'], $validated['image_url']);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $validated['image'] = $request->string('image_url')->toString();
        }
        $validated['sizes'] = $this->splitValues($request->input('sizes_text'));
        $validated['colors'] = $this->splitValues($request->input('colors_text'));
        DB::transaction(function () use ($product, $validated, $variants, $galleryUrls, $galleryImages): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->getKey());
            $before = [
                'price' => (float) $lockedProduct->price,
                'discount_price' => $lockedProduct->discount_price === null ? null : (float) $lockedProduct->discount_price,
                'flash_sale_price' => $lockedProduct->flash_sale_price === null ? null : (float) $lockedProduct->flash_sale_price,
                'flash_sale_ends_at' => $lockedProduct->flash_sale_ends_at?->toDateTimeString(),
                'stock' => $lockedProduct->stock,
            ];
            $lockedProduct->update($validated);
            $lockedProduct->update(['slug' => (Str::slug((string) $lockedProduct->name) ?: 'product').'-'.$lockedProduct->getKey()]);
            $lockedProduct->variants()->delete();
            $lockedProduct->variants()->createMany($variants);
            if ($variants !== []) {
                $lockedProduct->update(['stock' => array_sum(array_column($variants, 'stock'))]);
            }
            $this->syncGallery($lockedProduct, $galleryUrls, $galleryImages);
            $after = [
                'price' => (float) $lockedProduct->price,
                'discount_price' => $lockedProduct->discount_price === null ? null : (float) $lockedProduct->discount_price,
                'flash_sale_price' => $lockedProduct->flash_sale_price === null ? null : (float) $lockedProduct->flash_sale_price,
                'flash_sale_ends_at' => $lockedProduct->flash_sale_ends_at?->toDateTimeString(),
                'stock' => $lockedProduct->stock,
            ];
            $changes = [];
            foreach ($before as $field => $value) {
                if ($value !== $after[$field]) {
                    $changes[$field] = ['before' => $value, 'after' => $after[$field]];
                }
            }

            $changeSummary = collect($changes)
                ->map(fn (array $change, string $field): string => $field.' from '.($change['before'] ?? 'unset').' to '.($change['after'] ?? 'unset'))
                ->implode(', ');
            $description = 'Updated product '.$lockedProduct->name.'.';
            if ($changeSummary !== '') {
                $description .= ' Changed '.$changeSummary.'.';
            }
            ActivityLog::record('product_updated', $description, $lockedProduct);
        });

        return to_route('admin.products.index')->with('success', 'Product updated.');
    }

    public function toggleDiscount(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        $updatedProduct = DB::transaction(function () use ($product, $validated): Product {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->getKey());
            $lockedProduct->update(['discount_enabled' => $validated['enabled']]);
            ActivityLog::record(
                'product_updated',
                ($lockedProduct->discount_enabled ? 'Enabled' : 'Disabled').' discounts for product '.$lockedProduct->name.'.',
                $lockedProduct,
            );

            return $lockedProduct;
        }, attempts: 3);

        return response()->json([
            'success' => true,
            'message' => __($updatedProduct->discount_enabled ? 'admin.products.discount_activated' : 'admin.products.discount_deactivated'),
            'isActive' => $updatedProduct->discount_enabled,
            'effectivePrice' => $updatedProduct->effectivePrice(),
            'hasActiveDiscount' => $updatedProduct->hasActiveDiscount(),
        ]);
    }

    public function destroy(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        DB::transaction(function () use ($product): void {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->getKey());
            ActivityLog::record('product_deleted', 'Deleted product '.$lockedProduct->name.' (SKU '.$lockedProduct->sku.').', $lockedProduct);
            $lockedProduct->delete();
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Product deleted.']);
        }

        return back()->with('success', 'Product deleted.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'exists:categories,category_id'],
            'gender' => ['required', 'in:men,women,unisex'],
            'name' => ['required', 'string', 'max:180'],
            'sku' => ['required', 'string', 'max:80', Rule::unique('products', 'sku')->ignore($product?->getKey(), 'product_id')],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'discount_enabled' => $request->user()?->role === 'staff'
                ? ['prohibited']
                : ['sometimes', 'boolean'],
            'flash_sale_price' => ['nullable', 'numeric', 'gt:0', 'lt:price', 'required_with:flash_sale_ends_at'],
            'flash_sale_ends_at' => ['nullable', 'date', 'required_with:flash_sale_price'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'sizes_text' => ['nullable', 'string', 'max:500'],
            'colors_text' => ['nullable', 'string', 'max:1000'],
            'gallery_urls' => ['nullable', 'array', 'max:8'],
            'gallery_urls.*' => ['nullable', 'url', 'max:255'],
            'gallery_images' => ['nullable', 'array', 'max:8'],
            'gallery_images.*' => ['image', 'max:5120'],
            'variants' => ['nullable', 'array'],
            'variants.*.size' => ['required_with:variants', 'string', 'max:20'],
            'variants.*.color' => ['required_with:variants', 'string', 'max:40'],
            'variants.*.stock' => ['required_with:variants', 'integer', 'min:0'],
            'variants.*.price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.image_url' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function splitValues(?string $values): array
    {
        return collect(explode(',', (string) $values))
            ->map(fn (string $value): string => trim($value))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function syncGallery(Product $product, array $urls, array $images): void
    {
        $imageUrls = collect($urls)->filter()->values();

        foreach ($images as $image) {
            $imageUrls->push($image->store('products/gallery', 'public'));
        }

        DB::table('product_images')->where('product_id', $product->getKey())->delete();
        $rows = $imageUrls->unique()->values()->map(fn (string $url, int $index): array => [
            'product_id' => $product->getKey(),
            'image_url' => $url,
            'is_primary' => $index === 0,
        ])->all();

        if ($rows !== []) {
            DB::table('product_images')->insert($rows);
        }
    }
}
