@extends('backend.layouts.app')

@section('title', __('admin.coupons.edit'))
@section('heading', __('admin.coupons.edit'))

@section('content')
@include('backend.coupons._form')
@endsection
