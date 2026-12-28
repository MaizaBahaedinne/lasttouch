@extends('site.layout')

@section('title', __('site.menu.contact'))
@section('description', __('site.form.title'))

@section('content')
    @include('site.partials.breadcrumbs', ['class' => 'wrap py-5'])
    <h1 class="sr-only">{{ __('site.menu.contact') }}</h1>
    @include('site.partials.quote')
@endsection
