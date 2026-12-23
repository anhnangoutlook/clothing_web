@extends('backend.layouts.app')
@section('title', __('admin.banners.create'))
@section('heading', __('admin.banners.create_heading'))
@section('content')
@include('backend.banners._form')
@endsection
