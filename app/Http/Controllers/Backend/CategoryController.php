<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount([
                'products as gender_products_count' => fn ($query) => $query->whereColumn('products.gender', 'categories.gender'),
            ])
            ->orderByRaw("CASE WHEN gender = 'men' THEN 1 WHEN gender = 'women' THEN 2 WHEN gender = 'unisex' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->orderBy('category_id')
            ->get()
            ->groupBy(fn (Category $category): string => strtolower((string) $category->gender).'|'.strtolower(trim((string) $category->name)))
            ->map(function ($duplicates): Category {
                $category = $duplicates->sortBy('category_id')->first();
                $category->setAttribute('products_count', (int) $duplicates->sum('gender_products_count'));

                return $category;
            })
            ->values();

        $page = max(1, (int) request()->integer('page', 1));
        $paginator = new LengthAwarePaginator(
            $categories->forPage($page, 12)->values(),
            $categories->count(),
            12,
            $page,
            ['path' => request()->url(), 'pageName' => 'page'],
        );
        $paginator->withQueryString();

        return view('backend.categories.index', ['categories' => $paginator]);
    }

    public function create(): View
    {
        return view('backend.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules($request));
        $validated['slug'] = Str::slug($validated['gender'].' '.$validated['name']);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
            $validated['image_url'] = null;
        }
        Category::create($validated);

        return to_route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category): View
    {
        return view('backend.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate($this->validationRules($request, $category));
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
            $validated['image_url'] = null;
        }
        $validated['slug'] = Str::slug($validated['gender'].' '.$validated['name']);
        $category->update($validated);

        return to_route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Request $request, Category $category): JsonResponse|RedirectResponse
    {
        $category->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Category deleted.']);
        }

        return back()->with('success', 'Category deleted.');
    }

    private function validationRules(Request $request, ?Category $category = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('categories', 'name')
                    ->where(fn ($query) => $query->where('gender', $request->input('gender')))
                    ->ignore($category?->getKey(), 'category_id'),
            ],
            'gender' => ['required', Rule::in(['men', 'women', 'unisex'])],
            'image_url' => ['nullable', 'url', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
