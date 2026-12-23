@extends('backend.layouts.app')

@section('title', __('admin.products.edit_product'))
@section('heading', __('admin.products.edit_product'))

@section('content')
<div class="mb-6"><a href="{{ route('admin.products.index') }}" class="text-sm text-slate-500">← {{ __('admin.products.title') }}</a><h2 class="mt-2 text-2xl font-semibold">{{ __('admin.products.edit_product') }} {{ $product->name }}</h2></div>
@include('backend.products._form', ['product' => $product])
@endsection
