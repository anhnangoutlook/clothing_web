@extends('backend.layouts.app')

@section('title', __('admin.users.recently_joined'))
@section('heading', __('admin.users.recently_joined'))

@section('content')
<div class="mb-6"><a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500">{{ __('admin.users.all_users') }}</a><h2 class="mt-2 text-2xl font-semibold">{{ __('admin.users.recently_joined') }}</h2></div>
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">{{ __('admin.users.name') }}</th><th class="px-5 py-4">{{ __('admin.users.email') }}</th><th class="px-5 py-4">{{ __('admin.users.role') }}</th><th class="px-5 py-4">{{ __('admin.users.joined') }}</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($users as $user)<tr><td class="px-5 py-4 font-medium">{{ $user->name }}</td><td class="px-5 py-4">{{ $user->email }}</td><td class="px-5 py-4">{{ __('admin.users.role_'.$user->role) }}</td><td class="px-5 py-4">{{ $user->created_at->format('M d, Y') }}</td></tr>@empty<tr><td colspan="4" class="p-8 text-center text-slate-500">{{ __('admin.users.no_accounts') }}</td></tr>@endforelse</tbody></table></div>
@endsection
