<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CreatorCampaign;
use App\Models\CreatorFollow;
use App\Models\CreatorProfile;
use App\Models\User;
use App\Services\BusinessEventRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CreatorPortalController extends Controller
{
    public function directory(Request $request, BusinessEventRecorder $events): View
    {
        $creators = CreatorProfile::query()
            ->where('status', 'approved')
            ->withCount('followers')
            ->with(['campaigns' => fn ($query) => $query->where('status', 'published')->where(function ($builder): void {
                $builder->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })->where(function ($builder): void {
                $builder->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })])
            ->orderBy('public_name')
            ->paginate(24);

        foreach ($creators as $creator) {
            $events->record($request, 'ContentViewed', 'creator_profile', $creator->getKey(), 'web');
        }

        return view('frontend.creators.directory', compact('creators'));
    }

    public function application(Request $request): View
    {
        abort_unless($request->user()?->role === 'customer', 403);

        return view('frontend.creators.apply', [
            'profile' => $request->user()->creatorProfile,
        ]);
    }

    public function storeApplication(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->role === 'customer', 403);
        $validated = $request->validate([
            'public_name' => ['required', 'string', 'max:120'],
            'social_handle' => ['nullable', 'string', 'max:120'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'disclosure_text' => ['required', 'string', 'max:1000'],
            'terms_accepted' => ['accepted'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $profile = CreatorProfile::query()->where('user_id', $request->user()->getAuthIdentifier())->lockForUpdate()->first();
            $profileData = [
                'public_name' => $validated['public_name'],
                'social_handle' => $validated['social_handle'] ?? null,
                'website_url' => $validated['website_url'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'disclosure_text' => $validated['disclosure_text'],
                'terms_version' => '1',
                'terms_accepted_at' => now(),
                'status' => 'pending_review',
            ];

            if ($profile === null) {
                CreatorProfile::query()->create([
                    'user_id' => $request->user()->getAuthIdentifier(),
                    ...$profileData,
                ]);
            } else {
                $profile->update($profileData);
                CreatorCampaign::query()
                    ->where('creator_profile_id', $profile->getKey())
                    ->where('status', 'published')
                    ->update(['status' => 'paused', 'updated_at' => now()]);
            }
        });

        return to_route('creator.application')->with('success', 'Your creator application is submitted for review.');
    }

    public function campaigns(Request $request): View
    {
        $profile = CreatorProfile::query()->where('user_id', $request->user()->getAuthIdentifier())->first();
        $campaigns = $profile === null
            ? collect()
            : $profile->campaigns()->with('referralCodes')->latest()->get();

        return view('frontend.creators.campaigns', compact('profile', 'campaigns'));
    }

    public function acceptCampaign(Request $request, CreatorCampaign $creatorCampaign): RedirectResponse
    {
        $validated = $request->validate(['terms_accepted' => ['accepted']]);
        $profile = CreatorProfile::query()
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->firstOrFail();
        abort_unless($creatorCampaign->creator_profile_id === $profile->getKey(), 404);
        abort_unless(in_array($creatorCampaign->status, ['draft', 'pending_review'], true), 422);

        $creatorCampaign->update([
            'terms_accepted_at' => now(),
            'status' => 'pending_review',
        ]);

        return to_route('creator.campaigns')->with('success', 'Campaign terms accepted. The campaign is now awaiting approval.');
    }

    public function toggleFollow(
        Request $request,
        CreatorProfile $creatorProfile,
        BusinessEventRecorder $events,
    ): JsonResponse|RedirectResponse {
        abort_unless($creatorProfile->status === 'approved', 404);
        abort_unless($creatorProfile->user_id !== $request->user()->getAuthIdentifier(), 422);

        $followed = DB::transaction(function () use ($request, $creatorProfile): bool {
            User::query()->lockForUpdate()->findOrFail($request->user()->getAuthIdentifier());
            $follow = CreatorFollow::query()
                ->where('user_id', $request->user()->getAuthIdentifier())
                ->where('creator_profile_id', $creatorProfile->getKey());

            if ($follow->exists()) {
                $follow->delete();

                return false;
            }

            CreatorFollow::query()->create([
                'user_id' => $request->user()->getAuthIdentifier(),
                'creator_profile_id' => $creatorProfile->getKey(),
            ]);

            return true;
        });

        if ($followed) {
            $events->record($request, 'CreatorFollowed', 'creator_profile', $creatorProfile->getKey(), 'web');
        }

        if (! $request->expectsJson() && ! $request->ajax()) {
            return back()->with('success', $followed ? 'Creator followed.' : 'Creator unfollowed.');
        }

        return response()->json([
            'success' => true,
            'followed' => $followed,
            'message' => $followed ? 'Creator followed.' : 'Creator unfollowed.',
        ]);
    }
}
