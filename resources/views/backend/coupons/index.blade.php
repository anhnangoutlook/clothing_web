@extends('backend.layouts.app')

@section('title', __('admin.coupons.title'))
@section('heading', __('admin.coupons.title'))

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div><h2 class="text-2xl font-semibold">{{ __('admin.coupons.title') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.coupons.description') }}</p></div>
    <a href="{{ route('admin.coupons.create') }}" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">{{ __('admin.coupons.create') }}</a>
</div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">{{ __('admin.coupons.code') }}</th><th class="px-5 py-4">{{ __('admin.coupons.discount') }}</th><th class="px-5 py-4">{{ __('admin.coupons.minimum_order') }}</th><th class="px-5 py-4">{{ __('admin.coupons.uses') }}</th><th class="px-5 py-4">{{ __('admin.coupons.expires') }}</th><th class="px-5 py-4">{{ __('admin.common.status') }}</th><th class="px-5 py-4"></th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($coupons as $coupon)
                    <tr data-coupon-row>
                        <td class="px-5 py-4 font-bold tracking-wide">{{ $coupon->code }}</td>
                        <td class="px-5 py-4">{{ $coupon->type === 'percent' ? number_format($coupon->value, 2).'%' : \App\Support\CurrencyFormatter::format($coupon->value) }}</td>
                        <td class="px-5 py-4">{{ \App\Support\CurrencyFormatter::format($coupon->min_order_amount) }}</td>
                        <td class="px-5 py-4">{{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}</td>
                        <td class="px-5 py-4">{{ $coupon->expires_at?->format('M d, Y H:i') ?? __('admin.coupons.never') }}</td>
                        <td class="px-5 py-4"><span data-coupon-status class="rounded-full px-3 py-1 text-xs {{ $coupon->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $coupon->is_active ? __('admin.common.active') : __('admin.coupons.inactive') }}</span></td>
                        <td class="px-5 py-4">
                            <div class="flex gap-2">
                                @if (auth()->user()->role !== 'staff')
                                    <button type="button" data-coupon-toggle data-url="{{ route('admin.coupons.toggle', $coupon) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold">{{ $coupon->is_active ? __('admin.coupons.deactivate') : __('admin.coupons.activate') }}</button>
                                @endif
                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold">{{ __('admin.common.edit') }}</a>
                                @if (auth()->user()->role !== 'staff')
                                    <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" data-ajax-delete data-confirm="{{ __('admin.coupons.delete_confirm', ['code' => $coupon->code]) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700">{{ __('admin.common.delete') }}</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">{{ __('admin.coupons.empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5">{{ $coupons->links() }}</div>
</div>
@endsection
