@extends('backend.layouts.app')
@section('title', __('admin.banners.edit'))
@section('heading', __('admin.banners.edit_heading'))
@section('content')
@include('backend.banners._form')
@endsection
