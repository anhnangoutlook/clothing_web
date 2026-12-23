@extends('backend.layouts.app')

@section('title', __('admin.refunds.title'))
@section('heading', __('admin.refunds.heading'))

@section('content')
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-7">
        <div><h2 class="text-lg font-semibold">{{ __('admin.refunds.reports') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.refunds.description') }}</p></div>
        <form method="GET" class="flex items-center gap-2">
            <label for="refund-status" class="sr-only">{{ __('admin.refunds.filter_status') }}</label>
            <select id="refund-status" name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                <option value="">{{ __('admin.refunds.all_statuses') }}</option>
                @foreach (['pending', 'approved', 'rejected', 'completed'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ __('admin.refunds.status_'.$status) }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ __('admin.refunds.filter') }}</button>
        </form>
    </div>
    <div class="grid gap-4 p-5 sm:p-7">
        @forelse ($refundRequests as $refundRequest)
            @include('backend.refunds._request', ['refundRequest' => $refundRequest])
        @empty
            <p class="rounded-xl bg-slate-50 p-10 text-center text-sm text-slate-500">{{ __('admin.refunds.empty') }}</p>
        @endforelse
    </div>
    <div class="border-t border-slate-100 p-5">{{ $refundRequests->links() }}</div>
</section>
@endsection
