@extends('backend.layouts.app')

@section('title', __('admin.returns.title'))
@section('heading', __('admin.returns.title'))

@section('content')
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="border-b border-slate-100 px-5 py-5 sm:px-7"><h2 class="text-lg font-semibold">{{ __('admin.returns.requests') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.returns.inventory_notice') }}</p></div>
    <div class="divide-y divide-slate-100">
        @forelse ($returns as $orderReturn)
            <article data-status-container class="p-5 sm:p-7">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2"><h3 class="font-semibold">{{ __('admin.dashboard.order') }} #{{ $orderReturn->order?->order_number ?? $orderReturn->order_id }}</h3><span data-status-badge data-status="{{ $orderReturn->status }}" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold capitalize">{{ __('admin.returns.status_'.$orderReturn->status) }}</span></div>
                        <p class="mt-1 text-sm text-slate-500">{{ $orderReturn->user?->name ?? __('admin.returns.customer') }} · {{ $orderReturn->created_at->format('M d, Y') }}</p>
                        <p class="mt-3 text-sm leading-6 text-slate-700">{{ $orderReturn->reason }}</p>
                        <p class="mt-3 text-xs text-slate-500">{{ __('admin.returns.items', ['items' => $orderReturn->order?->items->map(fn ($item) => $item->product_name.' × '.$item->quantity)->implode(', ')]) }}</p>
                        @if ($orderReturn->admin_note)<p class="mt-2 text-sm text-slate-500">{{ __('admin.returns.admin_note') }}: {{ $orderReturn->admin_note }}</p>@endif
                    </div>
                    @if (in_array($orderReturn->status, ['pending', 'approved'], true))
                        <form method="POST" action="{{ route('admin.returns.status', $orderReturn) }}" data-ajax-return-status class="grid w-full max-w-sm gap-2 sm:w-auto sm:grid-cols-[auto_1fr_auto]">
                            @csrf @method('PATCH')
                            <label class="sr-only" for="return-status-{{ $orderReturn->id }}">{{ __('admin.returns.status_label') }}</label>
                            <select id="return-status-{{ $orderReturn->id }}" name="status" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                @if ($orderReturn->status === 'pending')
                                    <option value="approved">{{ __('admin.returns.approve_restock') }}</option>
                                    <option value="rejected">{{ __('admin.returns.reject') }}</option>
                                @else
                                    <option value="refunded">{{ __('admin.returns.mark_refunded') }}</option>
                                @endif
                            </select>
                            <input name="admin_note" value="{{ old('admin_note') }}" maxlength="2000" placeholder="{{ __('admin.returns.admin_note') }}" class="min-w-0 rounded-lg border border-slate-200 px-3 py-2 text-sm">
                            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ __('admin.returns.update') }}</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="p-10 text-center text-sm text-slate-500">{{ __('admin.returns.empty') }}</p>
        @endforelse
    </div>
    <div class="p-5">{{ $returns->links() }}</div>
</section>
@endsection
