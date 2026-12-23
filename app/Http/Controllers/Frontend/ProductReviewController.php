<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function store(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        abort_unless($product->is_active, 404);
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        $review = $product->reviews()->create([
            'user_id' => $request->user()->getAuthIdentifier(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'status' => 'approved',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for sharing your review.',
                'review' => [
                    'userName' => $request->user()->name,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'createdAt' => $review->created_at->format('M d, Y'),
                    'createdAtIso' => $review->created_at->toIso8601String(),
                ],
                'reviewCount' => $product->reviews()->where('status', 'approved')->count(),
                'averageRating' => (float) $product->reviews()->where('status', 'approved')->avg('rating'),
            ]);
        }

        return back()->with('success', 'Thank you for sharing your review.');
    }
}
