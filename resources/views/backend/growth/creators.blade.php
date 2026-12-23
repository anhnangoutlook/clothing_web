@extends('backend.layouts.master')

@section('title', 'Creators & referrals')
@section('heading', 'Creators & referrals')

@section('content')
    <div class="mx-auto max-w-7xl space-y-7">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><h1 class="text-2xl font-bold text-slate-900">Creator & referral workflow</h1><p class="mt-1 text-sm text-slate-600">Review partners, agree campaign terms, approve disclosure, then publish referral links.</p></div>
            <a href="{{ route('admin.growth.index') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700">Guardrail dashboard</a>
        </div>

        <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Creator applications</h2>
            <div class="mt-4 grid gap-4">
                @forelse ($profiles as $profile)
                    <article class="rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div><h3 class="font-semibold">{{ $profile->public_name }} <span class="text-xs font-normal capitalize text-slate-500">· {{ str_replace('_', ' ', $profile->status) }}</span></h3><p class="mt-1 text-sm text-slate-500">{{ $profile->user->email }} · {{ $profile->social_handle }}</p><p class="mt-2 text-sm text-slate-700">{{ $profile->bio }}</p><p class="mt-2 text-xs text-slate-600">Disclosure: {{ $profile->disclosure_text }}</p></div>
                            @if ($profile->status === 'pending_review')
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('admin.growth.creators.review', $profile) }}">@csrf @method('PATCH')<input type="hidden" name="decision" value="approved"><button class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white">Approve</button></form>
                                    <form method="POST" action="{{ route('admin.growth.creators.review', $profile) }}">@csrf @method('PATCH')<input type="hidden" name="decision" value="rejected"><button class="rounded-lg bg-rose-600 px-3 py-2 text-xs font-semibold text-white">Reject</button></form>
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No creator applications.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $profiles->links() }}</div>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Create campaign brief</h2>
            <form method="POST" action="{{ route('admin.growth.campaigns.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                @csrf
                <label class="text-sm font-medium">Approved creator
                    <select name="creator_profile_id" required class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2">@foreach ($approvedProfiles as $profile)<option value="{{ $profile->id }}">{{ $profile->public_name }}</option>@endforeach</select>
                </label>
                <label class="text-sm font-medium">Campaign name<input name="name" required maxlength="160" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-medium sm:col-span-2">Brief<textarea name="brief" required rows="3" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></textarea></label>
                <label class="text-sm font-medium sm:col-span-2">Contract / campaign terms<textarea name="terms" required rows="3" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></textarea></label>
                <label class="text-sm font-medium sm:col-span-2">Required disclosure<textarea name="disclosure_text" required rows="2" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2">Paid partnership with the store.</textarea></label>
                <label class="text-sm font-medium">Starts at<input type="datetime-local" name="starts_at" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-medium">Ends at<input type="datetime-local" name="ends_at" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-medium">Attribution window (days)<input type="number" name="attribution_window_days" min="1" max="90" value="30" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-medium">Reward type<select name="reward_type" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2"><option value="percent">Commission percent</option><option value="fixed">Fixed per order</option></select></label>
                <label class="text-sm font-medium">Reward value (0 = no commission)<input type="number" step="0.01" min="0" max="1000000" name="reward_value" value="0" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-medium">Hold after fulfillment (days)<input type="number" name="hold_days" min="1" max="180" value="30" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                <label class="text-sm font-medium">Holdout (0–50%)<input type="number" name="holdout_percent" min="0" max="50" value="0" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2"></label>
                <button class="justify-self-start rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white">Save draft</button>
            </form>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Campaign approvals</h2>
            <div class="mt-4 grid gap-4">
                @forelse ($campaigns as $campaign)
                    <article class="rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0"><h3 class="font-semibold">{{ $campaign->name }} <span class="text-xs font-normal capitalize text-slate-500">· {{ str_replace('_', ' ', $campaign->status) }}</span></h3><p class="mt-1 text-sm text-slate-500">{{ $campaign->creatorProfile->public_name }} · {{ $campaign->reward_value }} {{ $campaign->reward_type }} · {{ $campaign->attribution_window_days }} day window · {{ $campaign->holdout_percent }}% holdout</p><p class="mt-2 text-sm text-slate-700">{{ $campaign->brief }}</p><p class="mt-2 text-xs text-slate-600">Disclosure: {{ $campaign->disclosure_text }}</p>
                                @foreach ($campaign->referralCodes as $code)<p class="mt-2 break-all text-xs text-orange-700">{{ route('referral.visit', $code->code) }} ({{ $code->is_active ? 'active' : 'paused' }})</p>@endforeach
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @if (in_array($campaign->status, ['draft', 'pending_review'], true) && $campaign->terms_accepted_at)
                                    <form method="POST" action="{{ route('admin.growth.campaigns.status', $campaign) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white">Approve</button></form>
                                @endif
                                @if (in_array($campaign->status, ['approved', 'paused'], true))
                                    <form method="POST" action="{{ route('admin.growth.campaigns.status', $campaign) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="published"><button class="rounded-lg bg-orange-600 px-3 py-2 text-xs font-semibold text-white">{{ $campaign->status === 'paused' ? 'Resume' : 'Publish' }}</button></form>
                                @endif
                                @if ($campaign->status === 'published')
                                    <form method="POST" action="{{ route('admin.growth.campaigns.status', $campaign) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="paused"><button class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700">Pause</button></form>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No campaigns created yet.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $campaigns->links() }}</div>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Reward ledger · no automatic transfers</h2>
            <div class="mt-4 grid gap-3">
                @forelse ($rewards as $reward)
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 p-4 text-sm">
                        <div><p class="font-semibold">{{ $reward->creatorProfile->public_name }} · Order {{ $reward->order->order_number }} · ${{ number_format((float) $reward->amount, 2) }}</p><p class="mt-1 capitalize text-slate-500">{{ str_replace('_', ' ', $reward->status) }} · eligible {{ $reward->eligible_at?->toDateString() ?? 'after fulfillment' }} · {{ $reward->reason }}</p></div>
                        @if ($reward->status === 'review_hold')
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.growth.rewards.review', $reward) }}">@csrf @method('PATCH')<input type="hidden" name="decision" value="approve"><input type="hidden" name="reason" value="Approved after manual abuse review."><button class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white">Clear review hold</button></form>
                                <form method="POST" action="{{ route('admin.growth.rewards.review', $reward) }}">@csrf @method('PATCH')<input type="hidden" name="decision" value="reject"><input type="hidden" name="reason" value="Invalid or abusive attribution."><button class="rounded-lg bg-rose-600 px-3 py-2 text-xs font-semibold text-white">Reverse</button></form>
                            </div>
                        @elseif ($reward->status === 'eligible')
                            <form method="POST" action="{{ route('admin.growth.rewards.paid', $reward) }}">@csrf @method('PATCH')<button class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white">Record manual payout</button></form>
                        @endif
                    </article>
                @empty
                    <p class="text-sm text-slate-500">No creator rewards yet.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $rewards->links() }}</div>
        </section>
    </div>
@endsection
