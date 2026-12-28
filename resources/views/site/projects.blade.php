@extends('site.layout')

@section('title', __('site.projects.title'))
@section('description', __('site.projects.intro'))

@section('content')
    <section class="wrap py-14 lg:py-20">
        @include('site.partials.breadcrumbs', ['class' => 'mb-5'])
        <h1 class="h1" data-reveal="title">{{ __('site.projects.title') }}</h1>
        <p class="mt-4 text-lg">{{ $projects->isEmpty() ? __('site.projects.empty') : __('site.projects.intro') }}</p>
        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                @include('site.partials.photo', ['class' => $loop->iteration % 3 === 2 ? 'aspect-[3/4] lg:translate-y-14' : 'aspect-[3/4]', 'first' => $loop->first])
            @endforeach
        </div>
        <a href="{{ route('contact') }}#quote" class="btn btn-main mt-12 lg:mt-24">{{ __('site.menu.quote') }}</a>
    </section>
@endsection
