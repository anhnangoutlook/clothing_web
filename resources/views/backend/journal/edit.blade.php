@extends('backend.layouts.app')
@section('title', __('admin.journal.edit_post'))
@section('heading', __('admin.journal.edit_post'))
@section('content')
@include('backend.journal._form')
@endsection
