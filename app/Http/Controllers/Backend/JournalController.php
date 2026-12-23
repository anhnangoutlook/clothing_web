<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(): View
    {
        return view('backend.journal.index', [
            'posts' => Journal::orderByDesc('published_at')->orderByDesc('journal_id')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('backend.journal.create', ['post' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['image_url'] = $request->file('image_upload')?->store('journal', 'public') ?: ($validated['image_url'] ?? null);
        unset($validated['image_upload']);
        $validated['slug'] = $this->uniqueSlug(($validated['slug'] ?? null) ?: $validated['title']);
        Journal::create($validated);

        return to_route('admin.journal.index')->with('success', 'Journal post created.');
    }

    public function edit(Journal $journal): View
    {
        return view('backend.journal.edit', ['post' => $journal]);
    }

    public function update(Request $request, Journal $journal): RedirectResponse
    {
        $validated = $this->validated($request, $journal);
        $validated['image_url'] = $request->file('image_upload')?->store('journal', 'public') ?: ($validated['image_url'] ?? null) ?: $journal->getAttribute('image_url');
        unset($validated['image_upload']);
        $validated['slug'] = ($validated['slug'] ?? null) ?: $journal->getAttribute('slug');
        $journal->update($validated);

        return to_route('admin.journal.index')->with('success', 'Journal post updated.');
    }

    public function destroy(Request $request, Journal $journal): JsonResponse|RedirectResponse
    {
        $journal->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Journal post deleted.']);
        }

        return back()->with('success', 'Journal post deleted.');
    }

    private function validated(Request $request, ?Journal $journal = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('journals', 'slug')->ignore($journal?->getKey(), 'journal_id')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:50000'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'image_upload' => ['nullable', 'image', 'max:5120'],
            'published_at' => ['nullable', 'date'],
            'is_active' => ['required', 'boolean'],
        ]);
    }

    private function uniqueSlug(?string $slug): string
    {
        $base = Str::slug($slug ?: 'journal') ?: 'journal';
        $candidate = $base;
        $suffix = 2;

        while (Journal::where('slug', $candidate)->exists()) {
            $candidate = $base.'-'.$suffix++;
        }

        return $candidate;
    }
}
