@extends('site.layout')

@section('title', __('site.projects.title'))
@section('description', __('site.projects.intro'))

@section('content')
    <section class="wrap py-14 lg:py-20">
        <h1 class="h1">{{ __('site.projects.title') }}</h1>
        <p class="mt-4 text-lg">{{ $projects->isEmpty() ? __('site.projects.empty') : __('site.projects.intro') }}</p>
        <div class="mt-10 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                @include('site.partials.photo', ['class' => 'aspect-[3/4]'])
            @endforeach
        </div>
        <a href="{{ route('contact') }}#quote" class="btn btn-main mt-10">{{ __('site.menu.quote') }}</a>
    </section>
@endsection
