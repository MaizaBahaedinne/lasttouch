@extends('site.layout')

@section('title', __("site.services.$service"))
@section('description', __("site.desc.$service"))

@section('content')
    <section class="bg-plaster">
        <div class="wrap py-14 lg:py-20">
            <h1 class="h1 max-w-3xl">{{ __("site.services.$service") }}</h1>
            <p class="mt-5 max-w-prose text-lg">{{ __("site.desc.$service") }}</p>
            <a href="#quote" class="btn btn-main mt-8">{{ __('site.menu.quote') }}</a>
        </div>
    </section>

    <section class="wrap py-14 lg:py-20">
        <h2 class="h2">{{ __('site.service.includes') }}</h2>
        <ul class="mt-8 grid gap-x-12 sm:grid-cols-2">
            @foreach (__("site.items.$service") as $item)
                <li class="flex items-center gap-4 border-t border-ink/20 py-5 text-lg"><span class="size-3 shrink-0 rounded-se-md bg-copper"></span>{{ $item }}</li>
            @endforeach
        </ul>
    </section>

    @if ($projects->isNotEmpty())
        <section class="wrap pb-14 lg:pb-20">
            <h2 class="h2">{{ __('site.service.photos') }}</h2>
            <div class="mt-8 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    @include('site.partials.photo', ['class' => 'aspect-[3/4]'])
                @endforeach
            </div>
        </section>
    @endif

    @include('site.partials.quote')

    <section class="wrap py-14">
        <h2 class="text-xl font-bold">{{ __('site.service.others') }}</h2>
        <ul class="mt-5 grid gap-x-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (array_diff(config('company.services'), [$service]) as $other)
                <li class="border-t border-ink/20"><a class="block py-4 hover:text-copper hover:underline hover:underline-offset-4" href="{{ route('service', str_replace('_', '-', $other)) }}">{{ __("site.services.$other") }}</a></li>
            @endforeach
        </ul>
    </section>
@endsection
