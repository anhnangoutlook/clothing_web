<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReturnRequestController extends Controller
{
    public function store(Request $request, Order $order): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->getAuthIdentifier(), 404);
        abort_unless($order->status === 'completed', 422, 'Only completed orders can be returned.');

        $validated = $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $return = $order->returnRequests()->firstOrCreate(
            ['user_id' => $request->user()->getAuthIdentifier()],
            ['status' => 'requested', 'reason' => $validated['reason']],
        );

        return response()->json(['data' => $return], $return->wasRecentlyCreated ? 201 : 200);
    }
}
