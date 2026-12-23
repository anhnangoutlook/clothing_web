<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomClothingRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomClothingRequestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'currency' => ['required', 'string', 'size:3', 'alpha'],
            'requested_delivery_at' => ['nullable', 'date', 'after_or_equal:today'],
        ]);
        $validated['user_id'] = $request->user()->getAuthIdentifier();
        $validated['currency'] = strtoupper($validated['currency']);

        return response()->json(['data' => CustomClothingRequest::query()->create($validated)], 201);
    }
}
