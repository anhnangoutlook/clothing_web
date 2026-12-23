<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CreatorCampaign;
use App\Models\CreatorProfile;
use App\Models\CreatorReward;
use App\Models\Order;
use App\Models\ReferralCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CreatorCampaignAdminController extends Controller
{
    public function index(): View
    {
        $profiles = CreatorProfile::query()
            ->with('user')
            ->withCount('campaigns')
            ->latest()
            ->paginate(20, ['*'], 'profiles_page');
        $campaigns = CreatorCampaign::query()
            ->with(['creatorProfile', 'referralCodes'])
            ->latest()
            ->paginate(20, ['*'], 'campaigns_page');
        $rewards = CreatorReward::query()
            ->with(['creatorProfile', 'order'])
            ->latest()
            ->paginate(20, ['*'], 'rewards_page');
        $approvedProfiles = CreatorProfile::query()->where('status', 'approved')->orderBy('public_name')->get();

        return view('backend.growth.creators', compact('profiles', 'campaigns', 'rewards', 'approvedProfiles'));
    }

    public function reviewProfile(Request $request, CreatorProfile $creatorProfile): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'review_note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $creatorProfile, $validated): void {
            $profile = CreatorProfile::query()->lockForUpdate()->findOrFail($creatorProfile->getKey());
            abort_unless($profile->status === 'pending_review', 422, 'Only pending creator applications can be reviewed.');
            $profile->update([
                'status' => $validated['decision'],
                'reviewed_by' => $request->user()->getAuthIdentifier(),
                'reviewed_at' => now(),
                'review_note' => $validated['review_note'] ?? null,
            ]);
        });

        return back()->with('success', 'Creator application '.$validated['decision'].'.');
    }

    public function storeCampaign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'creator_profile_id' => ['required', 'exists:creator_profiles,id'],
            'name' => ['required', 'string', 'max:160'],
            'brief' => ['required', 'string', 'max:10000'],
            'terms' => ['required', 'string', 'max:10000'],
            'disclosure_text' => ['required', 'string', 'max:1000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'attribution_window_days' => ['required', 'integer', 'between:1,90'],
            'reward_type' => ['required', Rule::in(['percent', 'fixed'])],
            'reward_value' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'hold_days' => ['required', 'integer', 'between:1,180'],
            'holdout_percent' => ['required', 'integer', 'between:0,50'],
        ]);
        abort_unless(CreatorProfile::query()->whereKey($validated['creator_profile_id'])->where('status', 'approved')->exists(), 422, 'A campaign requires an approved creator profile.');
        if ($validated['reward_type'] === 'percent' && (float) $validated['reward_value'] > 50) {
            return back()->withErrors(['reward_value' => 'Commission percentage cannot exceed 50%.'])->withInput();
        }

        CreatorCampaign::query()->create([
            ...$validated,
            'created_by' => $request->user()->getAuthIdentifier(),
            'status' => 'draft',
        ]);

        return back()->with('success', 'Creator campaign brief and terms saved as a draft.');
    }

    public function updateCampaignStatus(Request $request, CreatorCampaign $creatorCampaign): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'published', 'paused', 'ended', 'rejected'])],
        ]);
        $status = $validated['status'];
        $creatorCampaign->loadMissing('creatorProfile');

        if ($status === 'approved') {
            abort_unless(in_array($creatorCampaign->status, ['draft', 'pending_review'], true), 422, 'Only submitted campaigns can be approved.');
            abort_unless($creatorCampaign->terms_accepted_at !== null, 422, 'The creator must accept campaign terms before approval.');
            abort_unless($creatorCampaign->creatorProfile->status === 'approved', 422, 'The creator profile must be approved.');
            $creatorCampaign->update([
                'status' => 'approved',
                'approved_by' => $request->user()->getAuthIdentifier(),
                'approved_at' => now(),
            ]);
        } elseif ($status === 'published') {
            abort_unless(in_array($creatorCampaign->status, ['approved', 'paused'], true), 422, 'Only approved or paused campaigns can be published.');
            abort_unless($creatorCampaign->terms_accepted_at !== null && $creatorCampaign->creatorProfile->status === 'approved', 422);
            abort_if($creatorCampaign->ends_at?->isPast(), 422, 'An expired campaign cannot be published.');
            $creatorCampaign->update(['status' => 'published']);
            if (! $creatorCampaign->referralCodes()->exists()) {
                do {
                    $code = Str::upper(Str::random(10));
                } while (ReferralCode::query()->where('code', $code)->exists());
                $creatorCampaign->referralCodes()->create(['code' => $code, 'is_active' => true]);
            } else {
                $creatorCampaign->referralCodes()->update(['is_active' => true]);
            }
        } else {
            abort_unless(in_array($creatorCampaign->status, ['published', 'approved', 'pending_review'], true), 422, 'This campaign cannot be moved to the selected status.');
            $creatorCampaign->update(['status' => $status]);
            if (in_array($status, ['paused', 'ended', 'rejected'], true)) {
                $creatorCampaign->referralCodes()->update(['is_active' => false]);
            }
        }

        return back()->with('success', 'Campaign status updated.');
    }

    public function reviewReward(Request $request, CreatorReward $creatorReward): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($creatorReward, $validated): void {
            $reward = CreatorReward::query()->lockForUpdate()->findOrFail($creatorReward->getKey());
            abort_unless($reward->status === 'review_hold', 422, 'This reward is not awaiting manual review.');

            if ($validated['decision'] === 'reject') {
                $reward->update([
                    'status' => 'reversed',
                    'reversed_at' => now(),
                    'reason' => $validated['reason'],
                ]);
                $reward->attribution()->update(['status' => 'invalid']);

                return;
            }

            $order = Order::query()->findOrFail($reward->order_id);
            abort_unless($order->status === 'completed' && $order->payment_status === 'paid', 422, 'The order must be fulfilled and paid before this reward can leave review.');
            $holdDays = (int) $reward->attribution()->with('campaign')->first()?->campaign?->hold_days;
            $reward->update([
                'status' => 'held',
                'eligible_at' => ($order->completed_at ?? now())->copy()->addDays(max(1, $holdDays)),
                'reason' => $validated['reason'],
            ]);
            $reward->attribution()->update(['status' => 'converted']);
        });

        return back()->with('success', 'Reward review recorded in the ledger.');
    }

    public function markRewardPaid(CreatorReward $creatorReward): RedirectResponse
    {
        DB::transaction(function () use ($creatorReward): void {
            $reward = CreatorReward::query()->lockForUpdate()->findOrFail($creatorReward->getKey());
            abort_unless($reward->status === 'eligible', 422, 'Only eligible rewards can be marked paid.');
            $reward->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        });

        return back()->with('success', 'Reward recorded as paid in the ledger. No transfer was initiated.');
    }
}
