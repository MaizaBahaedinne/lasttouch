@extends('site.layout')

@section('title', __('site.title'))
@section('description', __('site.intro'))

@section('content')
    @php($slug = fn (string $key) => str_replace('_', '-', $key))

    <section class="relative overflow-hidden lg:min-h-[min(calc(100svh-5rem),54rem)]">
        <div class="wrap relative z-10 lg:pointer-events-none lg:flex lg:min-h-[inherit] lg:items-center">
            <div class="py-12 lg:w-[45%] lg:pe-10">
                <h1 class="h1">@foreach (explode(' ', __('site.title')) as $word)<span class="word inline-block" style="--i:{{ $loop->index }}">{{ $word }}</span> @endforeach</h1>
                <div class="after-words lg:pointer-events-auto">
                    <p class="mt-6 max-w-prose text-lg">{{ __('site.intro') }}</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#quote" class="btn btn-main">{{ __('site.menu.quote') }}</a>
                        <a href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}" class="btn btn-line">WhatsApp</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative h-[28rem] lg:absolute lg:inset-y-0 lg:end-0 lg:h-auto lg:w-[54%]">
            @if ($projects->isNotEmpty())
                <img src="{{ $projects->first()->photoUrl() }}" alt="{{ $projects->first()->localTitle() }}" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover">
            @endif
            <canvas data-wall hidden class="absolute inset-0 h-full w-full" aria-hidden="true"></canvas>
            <p class="pointer-events-none absolute end-0 bottom-0 hidden bg-night px-5 py-3 text-sm pointer-fine:lg:block">{{ __('site.motion.hint') }}</p>
        </div>
    </section>

    <section class="wrap py-16 lg:py-20">
        <h2 class="h2" data-reveal="title">{{ __('site.home.behind') }}</h2>
        {{-- Mobile : grille 2 x 2. Ordinateur : liste a gauche, une seule illustration a droite. --}}
        <ul data-tour class="tour relative mt-10 grid grid-cols-2 gap-3 lg:flex lg:min-h-[27rem] lg:flex-col lg:justify-center lg:gap-0 lg:pe-[56%]">
            @foreach (config('company.service_groups.behind') as $service)
                <li class="{{ $loop->first ? 'active' : '' }}">
                    <a href="{{ route('service', $slug($service)) }}" class="flex h-full flex-col overflow-hidden rounded-tr-3xl bg-ink lg:block lg:overflow-visible lg:rounded-none lg:bg-transparent lg:py-4">
                        <div class="scene h-32 p-3 sm:h-48 lg:h-auto lg:p-8">@include("site.motion.$service")</div>
                        <h3 class="p-3 pt-1 text-sm font-semibold hyphens-auto wrap-anywhere sm:p-4 sm:text-base lg:p-0 lg:text-2xl lg:font-bold">{{ __("site.services.$service") }}</h3>
                        <div class="more hidden lg:grid"><p class="overflow-hidden text-lg">{{ __("site.desc.$service") }}</p></div>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="on-light bg-plaster text-ink">
        <div class="wrap py-20 lg:py-28">
            <h2 class="h2" data-reveal="title">{{ __('site.home.seen') }}</h2>
            <ul class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
                @foreach (config('company.service_groups.finish') as $service)
                    <li class="{{ $loop->index < 2 ? 'lg:col-span-3' : 'lg:col-span-2' }}" data-reveal="tile">
                        <a href="{{ route('service', $slug($service)) }}" class="group flex h-full flex-col overflow-hidden rounded-tr-tile bg-ink text-white transition-colors duration-500 hover:bg-copper">
                            <div class="{{ $loop->index < 2 ? 'h-56 lg:h-80' : 'h-56' }} overflow-hidden bg-night p-4">@include("site.motion.$service")</div>
                            <div class="p-6"><h3 class="text-xl font-bold">{{ __("site.services.$service") }}</h3><p class="mt-2">{{ __("site.desc.$service") }}</p></div>
                        </a>
                    </li>
                @endforeach
                <li class="sm:col-span-1 lg:col-span-6" data-reveal="tile">
                    <a href="#quote" class="flex h-full flex-col justify-between gap-4 rounded-tr-tile bg-copper p-7 text-white transition-colors duration-500 hover:bg-ink lg:flex-row lg:items-center lg:p-10">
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
                    <a href="{{ route('projects') }}" class="font-semibold underline underline-offset-8 hover:text-glow">{{ __('site.home.work_link') }}</a>
                </div>
                <div class="rail">
                    @foreach ($projects as $project)
                        @include('site.partials.photo', ['class' => 'h-[26rem] shrink-0 snap-center lg:h-[64svh] '.($loop->odd ? 'w-[78vw] sm:w-[26rem] lg:w-[34rem]' : 'w-[70vw] sm:w-80 lg:w-[25rem]')])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="on-light bg-plaster text-ink">
        <div class="wrap py-20 lg:py-28">
            <h2 class="h2" data-reveal="title">{{ __('site.home.steps') }}</h2>
            <div data-steps class="relative mt-14">
                <div class="absolute inset-y-0 start-0 w-1 bg-ink/15 lg:inset-x-0 lg:bottom-auto lg:h-1 lg:w-auto">
                    <div class="h-full w-full origin-top scale-y-(--done) bg-copper lg:origin-left lg:scale-x-(--done) lg:scale-y-100 rtl:lg:origin-right"></div>
                </div>
                <ol class="grid gap-10 ps-8 lg:grid-cols-4 lg:ps-0 lg:pt-8">
                    @foreach (__('site.steps') as [$title, $text])
                        <li><span class="text-5xl font-bold text-copper">{{ $loop->iteration }}</span><h3 class="mt-3 text-xl font-bold">{{ $title }}</h3><p class="mt-2">{{ $text }}</p></li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    @include('site.partials.quote', ['service' => ''])
@endsection
