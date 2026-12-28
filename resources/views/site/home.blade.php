@extends('site.layout')

@section('title', __('site.title'))
@section('description', __('site.intro'))

@section('content')
    @php($slug = fn (string $key) => str_replace('_', '-', $key))

    <section class="wrap grid items-center gap-12 py-12 lg:min-h-[min(calc(100svh-5rem),50rem)] lg:grid-cols-[1.15fr_1fr] lg:gap-16 lg:py-14">
        <div>
            <h1 class="h1">@foreach (explode(' ', __('site.title')) as $word)<span class="word inline-block" style="--i:{{ $loop->index }}">{{ $word }}</span> @endforeach</h1>
            <div class="after-words">
                <p class="mt-6 max-w-prose text-lg">{{ __('site.intro') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#quote" class="btn btn-main">{{ __('site.menu.quote') }}</a>
                    <a href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}" class="btn btn-line">WhatsApp</a>
                </div>
            </div>
        </div>
        <div class="mx-auto w-full max-w-sm lg:max-w-[min(34rem,calc(100svh-12rem))]">@include('site.motion.materials')</div>
    </section>

    @include('site.partials.partners')

    <section class="on-dark bg-main text-ivory">
        <div class="wrap py-16 lg:py-20">
        <h2 class="h2" data-reveal="title">{{ __('site.home.behind') }}</h2>
        {{-- Mobile : grille 2 x 2. Ordinateur : liste a gauche, une seule illustration a droite. --}}
        <ul data-tour class="tour relative mt-10 grid grid-cols-2 gap-3 lg:flex lg:min-h-[27rem] lg:flex-col lg:justify-center lg:gap-0 lg:pe-[56%]">
            @foreach (config('company.service_groups.behind') as $service)
                <li class="{{ $loop->first ? 'active' : '' }}">
                    <a href="{{ route('service', $slug($service)) }}" class="flex h-full flex-col overflow-hidden rounded-tr-3xl bg-deep lg:block lg:overflow-visible lg:rounded-none lg:bg-transparent lg:py-4">
                        <div class="scene h-32 p-3 sm:h-48 lg:h-auto lg:p-8">@include("site.motion.$service")</div>
                        <h3 class="p-3 pt-1 text-sm font-semibold hyphens-auto wrap-anywhere sm:p-4 sm:text-base lg:p-0 lg:text-2xl lg:font-bold">{{ __("site.services.$service") }}</h3>
                        <div class="more hidden lg:grid"><p class="overflow-hidden text-lg">{{ __("site.desc.$service") }}</p></div>
                    </a>
                </li>
            @endforeach
        </ul>
        </div>
    </section>

    <section>
        <div class="wrap py-20 lg:py-28">
            <h2 class="h2" data-reveal="title">{{ __('site.home.seen') }}</h2>
            <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
                @foreach (config('company.service_groups.finish') as $service)
                    <li class="{{ $loop->index < 2 ? 'lg:col-span-3' : 'lg:col-span-2' }}" data-reveal="tile">
                        <a href="{{ route('service', $slug($service)) }}" class="group flex h-full flex-col overflow-hidden rounded-tr-tile bg-cream transition-colors duration-500 hover:bg-main hover:text-ivory">
                            <div class="{{ $loop->index < 2 ? 'h-56 lg:h-80' : 'h-56' }} overflow-hidden bg-main p-4">@include("site.motion.$service")</div>
                            <div class="p-6"><h3 class="text-xl font-bold">{{ __("site.services.$service") }}</h3><p class="mt-2">{{ __("site.desc.$service") }}</p></div>
                        </a>
                    </li>
                @endforeach
                <li class="sm:col-span-1 lg:col-span-6" data-reveal="tile">
                    <a href="#quote" class="flex h-full flex-col justify-between gap-4 rounded-tr-tile bg-main p-7 text-ivory transition-colors duration-500 hover:bg-deep lg:flex-row lg:items-center lg:p-10">
                        <span class="text-2xl font-bold lg:text-3xl">{{ __('site.home.many') }}</span>
                        <span class="text-lg font-semibold underline underline-offset-8">{{ __('site.home.many_link') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    @if ($projects->isNotEmpty())
        <section data-gallery>
            <div class="stage py-16 lg:py-0">
                <div class="wrap mb-8 flex flex-wrap items-end justify-between gap-4">
                    <h2 class="h2" data-reveal="title">{{ __('site.home.work') }}</h2>
                    <a href="{{ route('projects') }}" class="font-semibold underline underline-offset-8">{{ __('site.home.work_link') }}</a>
                </div>
                <div class="rail">
                    @foreach ($projects as $project)
                        @include('site.partials.photo', ['class' => 'h-[26rem] shrink-0 snap-center lg:h-[64svh] '.($loop->odd ? 'w-[78vw] sm:w-[26rem] lg:w-[34rem]' : 'w-[70vw] sm:w-80 lg:w-[25rem]'), 'rail' => true])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="bg-cream">
        <div class="wrap py-20 lg:py-28">
            <h2 class="h2" data-reveal="title">{{ __('site.home.steps') }}</h2>
            <div data-steps class="relative mt-14">
                <div class="absolute inset-y-0 start-0 w-1 bg-main/20 lg:inset-x-0 lg:bottom-auto lg:h-1 lg:w-auto">
                    <div class="h-full w-full origin-top scale-y-(--done) bg-main lg:origin-left lg:scale-x-(--done) lg:scale-y-100 rtl:lg:origin-right"></div>
                </div>
                <ol class="grid gap-10 ps-8 lg:grid-cols-4 lg:ps-0 lg:pt-8">
                    @foreach (__('site.steps') as [$title, $text])
                        <li><span class="text-5xl font-bold">{{ $loop->iteration }}</span><h3 class="mt-3 text-xl font-bold">{{ $title }}</h3><p class="mt-2">{{ $text }}</p></li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    @include('site.partials.questions')

    @include('site.partials.quote', ['service' => ''])
@endsection
