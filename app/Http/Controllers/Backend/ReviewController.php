<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::query()->with(['product', 'user'])->latest()->paginate(20);

        return view('backend.reviews.index', compact('reviews'));
    }

    public function approve(Request $request, Review $review): JsonResponse|RedirectResponse
    {
        $status = $review->status === 'approved' ? 'pending' : 'approved';
        $review->update(['status' => $status]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $status === 'approved' ? 'Review approved.' : 'Review approval removed.',
                'status' => $status,
                'statusLabel' => ucfirst($status),
            ]);
        }

        return back()->with('success', $status === 'approved' ? 'Review approved.' : 'Review approval removed.');
    }

    public function destroy(Request $request, Review $review): JsonResponse|RedirectResponse
    {
        $review->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Review deleted.']);
        }

        return back()->with('success', 'Review deleted.');
    }
}
