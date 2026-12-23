<?php

namespace App\Http\Controllers\Backend;

use App\Events\ReturnAccepted;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ReturnRequest;
use App\Notifications\OrderActivityNotification;
use App\Services\CreatorRewardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class ReturnRequestController extends Controller
{
    public function accept(ReturnRequest $returnRequest, CreatorRewardService $creatorRewardService): RedirectResponse
    {
        if ($returnRequest->status === 'accepted') {
            return back()->with('success', 'Return request was already accepted.');
        }

        abort_unless($returnRequest->status === 'requested', 422, 'Only requested returns can be accepted.');
        $returnRequest->update(['status' => 'accepted', 'accepted_at' => now()]);
        $creatorRewardService->refreshForOrder(Order::query()->findOrFail($returnRequest->order_id));
        event(new ReturnAccepted(
            (string) Str::uuid(),
            $returnRequest->user_id,
            $returnRequest->id,
            $returnRequest->order_id,
            now()->toISOString(),
        ));
        $returnRequest->loadMissing(['order', 'user']);
        $returnRequest->user?->notify(new OrderActivityNotification(
            'Return request accepted',
            'Your return request for order '.($returnRequest->order?->order_number ?? $returnRequest->order_id).' was accepted.',
            route('my-orders.show', $returnRequest->order_id),
            'return_accepted',
            (int) $returnRequest->order_id,
        ));

        return back()->with('success', 'Return request accepted.');
    }
}
