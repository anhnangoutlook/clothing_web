<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Journal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function about(): View
    {
        return view('frontend.content.about');
    }

    public function journal(): View
    {
        return view('frontend.content.journal', [
            'posts' => Journal::where('is_active', true)
                ->where(fn ($query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->orderByDesc('published_at')
                ->orderByDesc('journal_id')
                ->paginate(12),
        ]);
    }

    public function showJournal(Journal $journal): View
    {
        abort_unless($journal->is_active && ($journal->published_at === null || $journal->published_at->isPast()), 404);

        return view('frontend.content.journal-show', compact('journal'));
    }

    public function contact(): View
    {
        return view('frontend.content.contact');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        ContactMessage::create($validated);

        return to_route('contact.create')->with('success', 'Thank you. Your message has been sent.');
    }
}
