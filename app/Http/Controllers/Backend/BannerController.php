<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('backend.banners.index', [
            'banners' => Banner::orderBy('sort_order')->orderBy('banner_id')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('backend.banners.create', ['banner' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['image_url'] = $request->file('image_upload')?->store('banners', 'public') ?: $validated['image_url'];
        unset($validated['image_upload']);
        Banner::create($validated);

        return to_route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner): View
    {
        return view('backend.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $this->validated($request, $banner);
        $validated['image_url'] = $request->file('image_upload')?->store('banners', 'public') ?: ($validated['image_url'] ?? $banner->getAttribute('image_url'));
        unset($validated['image_upload']);
        $banner->update($validated);

        return to_route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Request $request, Banner $banner): JsonResponse|RedirectResponse
    {
        $banner->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Banner deleted.']);
        }

        return back()->with('success', 'Banner deleted.');
    }

    private function validated(Request $request, ?Banner $banner = null): array
    {
        return $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'link_url' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! \is_string($value)) {
                        $fail('The '.$attribute.' must be a site path or an HTTP(S) URL.');

                        return;
                    }

                    $internal = str_starts_with($value, '/') && ! str_starts_with($value, '//');
                    $external = filter_var($value, FILTER_VALIDATE_URL)
                        && \in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);

                    if (! $internal && ! $external) {
                        $fail('The '.$attribute.' must be a site path or an HTTP(S) URL.');
                    }
                },
            ],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['required', 'boolean'],
            'image_url' => ['nullable', 'url', 'max:255', Rule::requiredIf($banner === null && ! $request->hasFile('image_upload'))],
            'image_upload' => ['nullable', 'image', 'max:5120'],
        ]);
    }
}
