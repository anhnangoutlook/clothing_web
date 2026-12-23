<form method="POST" action="{{ $coupon ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" data-ajax-coupon-save data-coupon-save-mode="{{ $coupon ? 'update' : 'create' }}" class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
    @csrf
    @if ($coupon)
        @method('PUT')
    @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.coupons.code_label') }}
            <input name="code" value="{{ old('code', $coupon?->code) }}" required maxlength="64" pattern="[A-Za-z0-9_-]+" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 uppercase">
        </label>
        <label class="text-sm font-medium">{{ __('admin.coupons.discount_type') }}
            <select name="type" required class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3">
                <option value="percent" @selected(old('type', $coupon?->type ?? 'percent') === 'percent')>{{ __('admin.coupons.percentage') }}</option>
                <option value="fixed" @selected(old('type', $coupon?->type) === 'fixed')>{{ __('admin.coupons.fixed_amount') }}</option>
            </select>
        </label>
        <label class="text-sm font-medium">{{ __('admin.coupons.discount_value') }}
            <input type="number" name="value" min="0" step="0.01" value="{{ old('value', $coupon?->value ?? 0) }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
        </label>
        <label class="text-sm font-medium">{{ __('admin.coupons.minimum_order_amount') }}
            <input type="number" name="min_order_amount" min="0" step="0.01" value="{{ old('min_order_amount', $coupon?->min_order_amount ?? 0) }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
        </label>
        <label class="text-sm font-medium">{{ __('admin.coupons.maximum_uses') }}
            <input type="number" name="max_uses" min="1" value="{{ old('max_uses', $coupon?->max_uses) }}" placeholder="{{ __('admin.coupons.unlimited') }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
        </label>
        <label class="text-sm font-medium sm:col-span-2">{{ __('admin.coupons.expires_at') }}
            <input type="datetime-local" name="expires_at" value="{{ old('expires_at', $coupon?->expires_at?->format('Y-m-d\TH:i')) }}" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3">
        </label>
        <label class="flex items-center gap-3 rounded-xl bg-slate-50 px-4 py-3 text-sm sm:col-span-2">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon?->is_active ?? true)) class="h-4 w-4 accent-emerald-600">
            {{ __('admin.coupons.active_checkout') }}
        </label>
    </div>
    <div class="mt-7 flex gap-3">
        <button class="rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white">{{ $coupon ? __('admin.coupons.save') : __('admin.coupons.create') }}</button>
        <a href="{{ route('admin.coupons.index') }}" class="rounded-xl border border-slate-200 px-6 py-3 font-semibold">{{ __('admin.common.cancel') }}</a>
    </div>
</form>
