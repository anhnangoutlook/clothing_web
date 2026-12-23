<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomClothingRequest;
use App\Models\TailoringBid;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TailoringBidController extends Controller
{
    public function store(Request $request, CustomClothingRequest $customClothingRequest): JsonResponse
    {
        if ($customClothingRequest->status !== 'open'
            || $customClothingRequest->user_id === $request->user()->getAuthIdentifier()) {
            throw ValidationException::withMessages(['request' => 'This request is not available for bidding.']);
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:1000000'],
            'currency' => ['required', 'string', 'size:3', 'alpha'],
            'proposal' => ['required', 'string', 'max:5000'],
            'user_id' => ['prohibited'],
        ]);
        validator([
            'request_id' => $customClothingRequest->id,
            'user_id' => $request->user()->getAuthIdentifier(),
        ], [
            'request_id' => [Rule::unique('tailoring_bids', 'custom_clothing_request_id')
                ->where('user_id', $request->user()->getAuthIdentifier())],
        ])->validate();
        $validated['user_id'] = $request->user()->getAuthIdentifier();
        $validated['currency'] = strtoupper($validated['currency']);

        $bid = TailoringBid::query()->create([
            ...$validated,
            'custom_clothing_request_id' => $customClothingRequest->id,
        ]);

        return response()->json(['data' => $bid], 201);
    }
}
