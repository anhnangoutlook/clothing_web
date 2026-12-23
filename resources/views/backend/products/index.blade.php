@extends('backend.layouts.app')

@section('title', __('admin.products.title'))
@section('heading', __('admin.products.heading'))

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3"><div><p class="text-sm text-slate-500">{{ __('admin.products.manage_catalog') }}</p><h2 class="mt-1 text-2xl font-semibold">{{ __('admin.products.title') }}</h2></div><a href="{{ route('admin.products.create') }}" class="rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white">+ {{ __('admin.common.create_new') }}</a></div>
<form method="GET" class="mb-4 flex max-w-md gap-2"><input name="search" value="{{ request('search') }}" placeholder="{{ __('shop.catalog.search_placeholder') }}" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm"><button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">{{ __('admin.common.search') }}</button></form>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white"><div class="overflow-x-auto"><table class="w-full min-w-[1150px] text-left text-sm">
    <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-4"><input type="checkbox" aria-label="{{ __('admin.products.select_all') }}"></th><th class="px-4 py-4">ID</th><th class="px-4 py-4">{{ __('admin.products.product_id') }}</th><th class="px-4 py-4">{{ __('admin.products.image') }}</th><th class="px-4 py-4">{{ __('admin.products.product_name') }}</th><th class="px-4 py-4">{{ __('app.common.price') }}</th><th class="px-4 py-4">{{ __('admin.products.discount_status') }}</th><th class="px-4 py-4">{{ __('admin.products.category') }}</th><th class="px-4 py-4">{{ __('admin.products.stock') }}</th><th class="px-4 py-4">{{ __('admin.common.actions') }}</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
        @forelse ($products as $product)
            <tr>
                <td class="px-4 py-4"><input type="checkbox" aria-label="{{ __('admin.products.select_product', ['product' => $product->name]) }}"></td>
                <td class="px-4 py-4 text-slate-500">{{ $product->id }}</td>
                <td class="px-4 py-4 font-medium">{{ $product->sku }}</td>
                <td class="px-4 py-4">@if ($product->image)<img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image) }}" alt="" class="h-12 w-12 rounded-lg object-cover">@else<div class="h-12 w-12 rounded-lg bg-slate-100"></div>@endif</td>
                <td class="max-w-56 px-4 py-4 font-semibold">{{ $product->name }}<span class="mt-1 block text-xs font-normal text-slate-500">{{ $product->is_active ? __('admin.common.active') : __('admin.common.hidden') }}</span></td>
                <td class="px-4 py-4" data-product-price><span data-effective-price class="{{ $product->hasActiveDiscount() ? 'font-semibold text-rose-600' : '' }}">${{ number_format($product->effectivePrice(), 2) }}</span><span data-regular-price class="{{ $product->hasActiveDiscount() ? 'block' : 'hidden' }} text-xs text-slate-400 line-through">${{ number_format($product->price, 2) }}</span></td>
                <td class="px-4 py-4">
                    @if (auth()->user()->role !== 'staff')
                        <button type="button" role="switch" aria-checked="{{ $product->discount_enabled ? 'true' : 'false' }}" aria-label="{{ __('admin.products.discount_toggle_for', ['product' => $product->name, 'status' => $product->discount_enabled ? __('admin.products.discount_on') : __('admin.products.discount_off')]) }}" data-product-discount-toggle data-url="{{ route('admin.products.discount', $product) }}" data-enabled="{{ $product->discount_enabled ? 'true' : 'false' }}" data-label-on="{{ __('admin.products.discount_on') }}" data-label-off="{{ __('admin.products.discount_off') }}" data-aria-on="{{ __('admin.products.discount_toggle_for', ['product' => $product->name, 'status' => __('admin.products.discount_on')]) }}" data-aria-off="{{ __('admin.products.discount_toggle_for', ['product' => $product->name, 'status' => __('admin.products.discount_off')]) }}" class="inline-flex items-center gap-2 text-xs font-semibold">
                            <span aria-hidden="true" data-discount-track class="relative h-6 w-11 rounded-full transition {{ $product->discount_enabled ? 'bg-emerald-500' : 'bg-slate-300' }}"><span data-discount-indicator class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white transition-transform {{ $product->discount_enabled ? 'translate-x-5' : 'translate-x-0' }}"></span></span>
                            <span data-discount-label>{{ $product->discount_enabled ? __('admin.products.discount_on') : __('admin.products.discount_off') }}</span>
                        </button>
                    @else
                        <span class="text-xs text-slate-500">{{ $product->discount_enabled ? __('admin.products.discount_on') : __('admin.products.discount_off') }}</span>
                    @endif
                </td>
                <td class="px-4 py-4">{{ $product->category?->name ?? '—' }}</td>
                <td class="px-4 py-4"><span class="{{ $product->stock < 6 ? 'text-rose-600' : 'text-slate-700' }}">{{ $product->stock }}</span></td>
                <td class="px-4 py-4"><div class="flex gap-2"><a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-amber-400 px-3 py-2 text-xs font-semibold text-white">{{ __('admin.common.edit') }}</a>@if (auth()->user()->role !== 'staff')<form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-ajax-delete data-confirm="{{ __('admin.products.delete_confirm') }}">@csrf @method('DELETE')<button class="rounded-lg bg-red-500 px-3 py-2 text-xs font-semibold text-white">{{ __('admin.common.delete') }}</button></form>@endif</div></td>
            </tr>
        @empty
            <tr><td colspan="10" class="px-5 py-14 text-center text-slate-500">{{ __('admin.products.empty') }}</td></tr>
        @endforelse
    </tbody>
</table></div><div class="p-5">{{ $products->links() }}</div></div>
@endsection
