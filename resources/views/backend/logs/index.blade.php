@extends('backend.layouts.app')

@section('title', __('admin.logs.title'))
@section('heading', __('admin.logs.title'))

@section('content')
<div class="mb-6"><p class="text-sm text-slate-500">{{ __('admin.logs.description') }}</p><h2 class="mt-1 text-2xl font-semibold">{{ __('admin.logs.title') }}</h2></div>
<form method="GET" action="{{ route('admin.logs.index') }}" class="mb-5 flex flex-wrap gap-3 rounded-2xl border border-slate-200 bg-white p-4">
    <input type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('admin.logs.search_placeholder') }}" class="min-w-60 flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
    <select name="role" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm">
        <option value="">{{ __('admin.logs.all_roles') }}</option>
        @foreach (['super_admin', 'admin', 'staff', 'cashier', 'delivery', 'customer', 'user'] as $role)
            <option value="{{ $role }}" @selected(request('role') === $role)>{{ __('admin.users.role_'.$role) }}</option>
        @endforeach
    </select>
    <button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">{{ __('admin.common.search') }}</button>
</form>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white"><div class="overflow-x-auto"><table class="w-full min-w-[1100px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">{{ __('admin.logs.time') }}</th><th class="px-5 py-4">{{ __('admin.logs.actor') }}</th><th class="px-5 py-4">{{ __('admin.logs.role') }}</th><th class="px-5 py-4">{{ __('admin.logs.action') }}</th><th class="px-5 py-4">{{ __('admin.logs.description_column') }}</th><th class="px-5 py-4">{{ __('admin.logs.ip_address') }}</th></tr></thead><tbody class="divide-y divide-slate-100">
    @forelse ($logs as $log)
        @php($role = $log->role ?? $log->user?->role ?? 'system')
        @php($action = str_replace('_', ' ', $log->action))
        <tr>
            <td class="whitespace-nowrap px-5 py-4 text-slate-500">{{ $log->created_at->format('M d, Y H:i') }}</td>
            <td class="px-5 py-4"><span class="block font-medium">{{ $log->user?->name ?? __('admin.common.system') }}</span><span class="text-xs text-slate-500">{{ $log->user?->email ?? '—' }}</span></td>
            <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ in_array($role, ['super_admin', 'admin'], true) ? 'bg-emerald-50 text-emerald-700' : ($role === 'staff' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-600') }}">{{ $role === 'system' ? __('admin.common.system') : __('admin.users.role_'.$role) }}</span></td>
            <td class="px-5 py-4"><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">{{ ucwords($action) }}</span></td>
            <td class="max-w-xl px-5 py-4 text-slate-600">{{ $log->description ?? $log->detail ?? '—' }}</td>
            <td class="whitespace-nowrap px-5 py-4 font-mono text-xs text-slate-500">{{ $log->ip_address ?? '—' }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="p-10 text-center text-slate-500">{{ __('admin.logs.no_matches') }}</td></tr>
    @endforelse
</tbody></table></div><div class="p-5">{{ $logs->links() }}</div></div>
@endsection
