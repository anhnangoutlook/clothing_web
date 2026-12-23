@extends('backend.layouts.app')

@section('title', __('admin.coupons.create'))
@section('heading', __('admin.coupons.create'))

@section('content')
@include('backend.coupons._form')
@endsection
