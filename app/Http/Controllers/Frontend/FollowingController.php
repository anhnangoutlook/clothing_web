<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use App\Models\UserFollow;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FollowingController extends Controller
{
    public function index(Request $request): View
    {
        $followedCategoryIds = $request->user()->follows()
            ->where('followable_type', 'category')
            ->orderByDesc('created_at')
            ->pluck('followable_id')
            ->map(static fn (int|string $id): int => (int) $id)
            ->all();

        $categories = Category::query()
            ->where('is_active', true)
            ->whereIn('category_id', $followedCategoryIds)
            ->withCount([
                'products as active_products_count' => static fn (Builder $query) => $query->where('is_active', true),
            ])
            ->get()
            ->sortBy(static fn (Category $category): int => array_search(
                (int) $category->getKey(),
                $followedCategoryIds,
                true,
            ))
            ->values();

        return view('frontend.profile.following', ['categories' => $categories]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'followable_type' => ['required', 'in:category'],
            'followable_id' => ['required', 'integer', 'min:1'],
        ]);
        $category = Category::query()
            ->whereKey($validated['followable_id'])
            ->where('is_active', true)
            ->firstOrFail();
        $user = $request->user();

        $isFollowing = DB::transaction(function () use ($user, $category): bool {
            User::query()->whereKey($user->getAuthIdentifier())->lockForUpdate()->firstOrFail();
            $follow = UserFollow::query()
                ->where('user_id', $user->getAuthIdentifier())
                ->where('followable_type', 'category')
                ->where('followable_id', $category->getKey())
                ->lockForUpdate()
                ->first();

            if ($follow !== null) {
                $follow->delete();

                return false;
            }

            $user->follows()->create([
                'followable_type' => 'category',
                'followable_id' => $category->getKey(),
            ]);

            return true;
        }, attempts: 3);

        return response()->json([
            'success' => true,
            'followed' => $isFollowing,
            'followable_type' => 'category',
            'followable_id' => $category->getKey(),
            'message' => $isFollowing
                ? 'You are now following '.$category->name.'.'
                : 'You unfollowed '.$category->name.'.',
        ]);
    }
}
