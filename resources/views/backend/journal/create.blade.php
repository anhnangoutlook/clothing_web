@extends('backend.layouts.app')
@section('title', __('admin.journal.create_post'))
@section('heading', __('admin.journal.create_post'))
@section('content')
@include('backend.journal._form')
@endsection
