@php(App\Http\Middleware\SetSiteLocale::apply((string) request()->segment(1)))
@extends('site.layout')

@section('title', __('seo.missing.title'))
@section('description', __('seo.missing.text'))
@section('head')<meta name="robots" content="noindex">@endsection

@section('content')
    <section class="wrap py-16 lg:py-24">
        <h1 class="h1">{{ __('seo.missing.title') }}</h1>
        <p class="mt-6 max-w-prose text-lg">{{ __('seo.missing.text') }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="btn btn-main">{{ __('seo.home') }}</a>
            <a href="{{ route('contact') }}" class="btn btn-line">{{ __('site.menu.contact') }}</a>
        </div>
        <h2 class="mt-16 text-xl font-bold">{{ __('site.services_title') }}</h2>
        <ul class="mt-5 grid gap-x-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('company.services') as $service)
                <li class="border-t border-main/25"><a class="block py-4 hover:underline hover:underline-offset-4" href="{{ route('service', str_replace('_', '-', $service)) }}">{{ __("site.services.$service") }}</a></li>
            @endforeach
        </ul>
    </section>
@endsection
