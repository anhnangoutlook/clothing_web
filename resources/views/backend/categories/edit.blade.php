@extends('backend.layouts.app')

@section('title', __('admin.categories.edit_category'))
@section('heading', __('admin.categories.edit_category'))

@section('content')
<div class="mb-6"><a href="{{ route('admin.categories.index') }}" class="text-sm text-slate-500">← {{ __('admin.categories.title') }}</a><h2 class="mt-2 text-2xl font-semibold">{{ __('admin.categories.edit_category') }} {{ $category->name }}</h2></div>
@include('backend.categories._form', ['category' => $category])
@endsection
