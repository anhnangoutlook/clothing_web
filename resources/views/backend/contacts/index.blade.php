@extends('backend.layouts.app')

@section('title', __('admin.chat.title'))
@section('heading', __('admin.chat.title'))

@section('content')
<div class="mb-6"><h2 class="text-2xl font-semibold">{{ __('admin.chat.title') }}</h2><p class="mt-1 text-sm text-slate-500">{{ __('admin.chat.description') }}</p></div>
<div class="space-y-4">
    @forelse ($messages as $message)
        <article class="rounded-2xl border {{ $message->is_read ? 'border-slate-200 bg-white' : 'border-orange-200 bg-orange-50/40' }} p-5">
            <div class="flex flex-wrap items-start justify-between gap-4"><div><div class="flex flex-wrap items-center gap-2"><h3 class="font-semibold">{{ $message->subject }}</h3>@unless ($message->is_read)<span class="rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-800">{{ __('admin.chat.unread') }}</span>@endunless</div><p class="mt-1 text-sm text-slate-600">{{ $message->name }} · <a href="mailto:{{ $message->email }}" class="text-emerald-700">{{ $message->email }}</a>@if ($message->phone) · {{ $message->phone }}@endif</p></div><time class="text-xs text-slate-500">{{ $message->created_at->format('M d, Y · g:i A') }}</time></div>
            <p class="mt-4 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $message->message }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
                @unless ($message->is_read)<form method="POST" action="{{ route('admin.contacts.read', $message) }}">@csrf @method('PATCH')<button class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white">{{ __('admin.chat.mark_read') }}</button></form>@endunless
                @if (auth()->user()->role !== 'staff')<form method="POST" action="{{ route('admin.contacts.destroy', $message) }}" onsubmit="return confirm(@js(__('admin.chat.delete_confirm')))">@csrf @method('DELETE')<button class="rounded-lg border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700">{{ __('admin.common.delete') }}</button></form>@endif
            </div>
        </article>
    @empty
        <div class="rounded-2xl border border-slate-200 bg-white px-5 py-14 text-center text-slate-500">{{ __('admin.chat.empty') }}</div>
    @endforelse
</div>
<div class="mt-5">{{ $messages->links() }}</div>
@endsection
