@extends('site.layout')

@section('title', __("site.services.$service"))
@section('description', __("site.desc.$service"))

@section('content')
    <section class="wrap grid items-center gap-10 py-14 lg:min-h-[34rem] lg:grid-cols-2 lg:py-20">
        <div>
            @include('site.partials.breadcrumbs', ['class' => 'mb-5'])
            <h1 class="h1">@foreach (explode(' ', __("site.services.$service")) as $word)<span class="word inline-block" style="--i:{{ $loop->index }}">{{ $word }}</span> @endforeach</h1>
            <p class="mt-6 max-w-prose text-lg">{{ __("seo.detail.$service") }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#quote" class="btn btn-main">{{ __('site.menu.quote') }}</a>
                <a href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}" class="btn btn-line">{{ __('site.whatsapp') }}</a>
            </div>
        </div>
        <div class="aspect-[4/3] overflow-hidden rounded-tr-tile bg-main p-4">@include("site.motion.$service")</div>
    </section>

    <section class="bg-cream">
        <div class="wrap py-16 lg:py-24">
            <h2 class="h2" data-reveal="title">{{ __('site.service.includes') }}</h2>
            <ul class="mt-10 grid gap-4 sm:grid-cols-2">
                @foreach (__("site.items.$service") as $item)
                    <li data-reveal="tile" class="flex items-center gap-5 bg-ivory p-6 text-lg font-semibold"><span class="size-6 shrink-0 rounded-tr-xl bg-accent"></span>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    @if ($projects->isNotEmpty())
        <section class="wrap py-16 lg:py-24">
            <h2 class="h2" data-reveal="title">{{ __('site.service.photos') }}</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    @include('site.partials.photo', ['class' => 'aspect-[3/4]'])
                @endforeach
            </div>
        </section>
    @endif

    @include('site.partials.questions')

    @include('site.partials.quote')

    <section class="wrap py-14">
        <h2 class="text-xl font-bold">{{ __('site.service.others') }}</h2>
        <ul class="mt-5 grid gap-x-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (array_diff(config('company.services'), [$service]) as $other)
                <li class="border-t border-main/25"><a class="block py-4 hover:underline hover:underline-offset-4" href="{{ route('service', str_replace('_', '-', $other)) }}">{{ __("site.services.$other") }}</a></li>
            @endforeach
        </ul>
    </section>
@endsection
