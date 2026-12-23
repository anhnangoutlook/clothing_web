<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        return view('backend.coupons.index', [
            'coupons' => Coupon::query()->latest('coupon_id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('backend.coupons.create', ['coupon' => null]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $this->validated($request);
        DB::transaction(function () use ($validated): void {
            $coupon = Coupon::query()->create($validated);
            ActivityLog::record('coupon_created', 'Created coupon '.$coupon->code.'.', $coupon);
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Coupon created.']);
        }

        return to_route('admin.coupons.index')->with('success', 'Coupon created.');
    }

    public function edit(Coupon $coupon): View
    {
        return view('backend.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon): JsonResponse|RedirectResponse
    {
        $validated = $this->validated($request, $coupon);
        DB::transaction(function () use ($coupon, $validated): void {
            $lockedCoupon = Coupon::query()->lockForUpdate()->findOrFail($coupon->getKey());
            $lockedCoupon->update($validated);
            ActivityLog::record('coupon_updated', 'Updated coupon '.$lockedCoupon->code.'.', $lockedCoupon);
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Coupon updated.']);
        }

        return to_route('admin.coupons.index')->with('success', 'Coupon updated.');
    }

    public function toggle(Coupon $coupon): JsonResponse
    {
        $isActive = DB::transaction(function () use ($coupon): bool {
            $lockedCoupon = Coupon::query()->lockForUpdate()->findOrFail($coupon->getKey());
            $lockedCoupon->update(['is_active' => ! $lockedCoupon->is_active]);
            ActivityLog::record(
                'coupon_updated',
                ($lockedCoupon->is_active ? 'Activated' : 'Deactivated').' coupon '.$lockedCoupon->code.'.',
                $lockedCoupon,
            );

            return $lockedCoupon->is_active;
        }, attempts: 3);

        return response()->json([
            'success' => true,
            'message' => $isActive ? 'Coupon activated.' : 'Coupon deactivated.',
            'isActive' => $isActive,
        ]);
    }

    public function destroy(Request $request, Coupon $coupon): JsonResponse|RedirectResponse
    {
        DB::transaction(function () use ($coupon): void {
            $lockedCoupon = Coupon::query()->lockForUpdate()->findOrFail($coupon->getKey());
            ActivityLog::record('coupon_deleted', 'Deleted coupon '.$lockedCoupon->code.'.', $lockedCoupon);
            $lockedCoupon->delete();
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Coupon deleted.']);
        }

        return to_route('admin.coupons.index')->with('success', 'Coupon deleted.');
    }

    private function validated(Request $request, ?Coupon $coupon = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        $rules = [
            'code' => [
                'required',
                'string',
                'max:64',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('coupons', 'code')->ignore($coupon?->getKey(), 'coupon_id'),
            ],
            'type' => ['required', Rule::in(['percent', 'fixed'])],
            'value' => ['required', 'numeric', 'min:0'],
            'min_order_amount' => ['required', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['required', 'boolean'],
        ];

        if ($request->input('type') === 'percent') {
            $rules['value'][] = 'max:100';
        }

        return $request->validate($rules);
    }
}
