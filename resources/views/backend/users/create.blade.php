@extends('backend.layouts.app')

@section('title', __('admin.users.add_user'))
@section('heading', __('admin.users.add_user'))

@section('content')
<div class="mb-6"><a href="{{ route('admin.users.index') }}" class="text-sm text-slate-500">← {{ __('admin.users.title') }}</a><h2 class="mt-2 text-2xl font-semibold">{{ __('admin.users.create_account') }}</h2></div>
@include('backend.users._form', ['user' => null, 'defaultRole' => $defaultRole])
@endsection
