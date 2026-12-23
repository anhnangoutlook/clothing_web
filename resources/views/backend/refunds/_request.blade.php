<article class="rounded-xl border border-slate-200 p-4 sm:p-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                @if ($refundRequest->order)
                    <a href="{{ route('admin.orders.show', $refundRequest->order) }}" class="font-semibold hover:text-emerald-700">{{ __('admin.refunds.order', ['number' => $refundRequest->order->order_number]) }}</a>
                @else
                    <h4 class="font-semibold">{{ __('admin.refunds.order', ['number' => $refundRequest->order_id]) }}</h4>
                @endif
                <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize {{ $refundRequest->status === 'pending' ? 'bg-amber-100 text-amber-800' : ($refundRequest->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800') }}">{{ __('admin.refunds.status_'.$refundRequest->status) }}</span>
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ $refundRequest->user?->name ?? __('admin.refunds.customer') }} · {{ $refundRequest->created_at->format('M d, Y') }}</p>
        </div>
        <p class="text-sm font-semibold">{{ __('admin.refunds.amount', ['amount' => number_format((float) $refundRequest->refund_amount, 2)]) }}</p>
    </div>
    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
        <div><dt class="text-slate-500">{{ __('admin.refunds.problem_reason') }}</dt><dd class="mt-1 font-medium">{{ __('shop.refunds.'.$refundRequest->reason) }}</dd></div>
        <div><dt class="text-slate-500">{{ __('admin.refunds.preferred_solution') }}</dt><dd class="mt-1 font-medium">{{ __('shop.refunds.'.$refundRequest->solution_type) }}</dd></div>
    </dl>
    @if ($refundRequest->description)<p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $refundRequest->description }}</p>@endif
    @if ($refundRequest->proof_image)
        <a href="{{ asset('storage/'.$refundRequest->proof_image) }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-block">
            <img src="{{ asset('storage/'.$refundRequest->proof_image) }}" alt="{{ __('admin.refunds.proof_alt', ['number' => $refundRequest->order?->order_number ?? $refundRequest->order_id]) }}" class="h-32 w-40 rounded-lg border border-slate-200 object-cover">
            <span class="mt-1 block text-xs font-semibold text-emerald-700">{{ __('admin.refunds.view_proof') }}</span>
        </a>
    @endif
    @if ($refundRequest->admin_note)<p class="mt-3 text-sm text-slate-600">{{ __('admin.refunds.admin_note') }}: {{ $refundRequest->admin_note }}</p>@endif
    @if ($refundRequest->status === 'pending')
        <div class="mt-5 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2">
            <form method="POST" action="{{ route('admin.refunds.approve', $refundRequest) }}" class="grid gap-2">
                @csrf
                @method('PATCH')
                <label class="grid gap-1 text-xs font-medium text-slate-600">{{ __('admin.refunds.optional_note') }}
                    <input name="admin_note" maxlength="2000" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-normal" value="{{ old('admin_note') }}">
                </label>
                <button class="rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white">{{ __('admin.refunds.approve_resolve') }}</button>
            </form>
            <form method="POST" action="{{ route('admin.refunds.reject', $refundRequest) }}" class="grid gap-2">
                @csrf
                @method('PATCH')
                <label class="grid gap-1 text-xs font-medium text-slate-600">{{ __('admin.refunds.rejection_reason') }}
                    <input name="admin_note" maxlength="2000" required class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-normal" value="{{ old('admin_note') }}">
                </label>
                <button class="rounded-lg bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white">{{ __('admin.refunds.reject_request') }}</button>
            </form>
        </div>
    @endif
</article>
