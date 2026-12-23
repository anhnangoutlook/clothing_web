@extends('backend.layouts.app')

@section('title', __('admin.reviews.title'))
@section('heading', __('admin.reviews.title'))

@section('content')
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-7">
        <div><h2 class="text-lg font-semibold">{{ __('admin.reviews.customer_reviews') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.reviews.description') }}</p></div>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse ($reviews as $review)
            <article class="flex flex-wrap items-start justify-between gap-4 p-5 sm:p-7">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2"><h3 class="font-semibold">{{ $review->product?->name ?? __('admin.reviews.deleted_product') }}</h3><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">{{ $review->rating }} / 5</span><span data-status-badge data-status="{{ $review->status }}" class="rounded-full px-3 py-1 text-xs font-semibold {{ $review->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ __('admin.reviews.status_'.$review->status) }}</span></div>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $review->comment }}</p>
                    <p class="mt-2 text-xs text-slate-400">{{ $review->user?->name ?? __('admin.reviews.customer') }} · {{ $review->created_at->format('M d, Y') }}</p>
                </div>
                <div class="flex shrink-0 gap-2">
                    <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" data-ajax-review-approve>@csrf @method('PATCH')<button class="rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white">{{ $review->status === 'approved' ? __('admin.reviews.unapprove') : __('admin.reviews.approve') }}</button></form>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-ajax-delete data-confirm="{{ __('admin.reviews.delete_confirm') }}">@csrf @method('DELETE')<button class="rounded-full border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-700">{{ __('admin.common.delete') }}</button></form>
                </div>
            </article>
        @empty
            <p class="p-10 text-center text-sm text-slate-500">{{ __('admin.reviews.empty') }}</p>
        @endforelse
    </div>
    <div class="p-5">{{ $reviews->links() }}</div>
</section>
@endsection
