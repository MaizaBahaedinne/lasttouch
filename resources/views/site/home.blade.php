@extends('site.layout')

@section('title', __('site.title'))
@section('description', __('site.intro'))

@section('content')
    <section class="on-dark relative overflow-hidden bg-ink text-white">
        <div class="wrap">
            <div class="py-14 md:flex md:min-h-[38rem] md:w-1/2 md:flex-col md:justify-center md:pe-10">
                <h1 class="h1">{{ __('site.title') }}</h1>
                <p class="mt-5 max-w-prose text-lg">{{ __('site.intro') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#quote" class="btn btn-main">{{ __('site.menu.quote') }}</a>
                    <a href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}" class="btn btn-line">WhatsApp</a>
                </div>
            </div>
        </div>
        {{-- Coupe de mur : reseaux, platre, puis carrelage pose sauf le dernier carreau --}}
        <svg viewBox="640 0 800 620" preserveAspectRatio="xMinYMid slice" role="img" aria-label="{{ __('site.illustration') }}" class="h-72 w-full md:absolute md:inset-y-0 md:end-0 md:h-full md:w-1/2 rtl:-scale-x-100">
            <g fill="none" stroke-linejoin="round">
                <path d="M720 0V160q0 40 40 40H1100M690 620V480q0-40 40-40H1100" stroke="#7d3519" stroke-width="30"/>
                <path d="M714 0V160q0 46 46 46M684 620V480q0-46 46-46H1100M760 194H1100" stroke="#d9784d" stroke-width="8"/>
                <path d="M820 0V100H1100M740 320H1100M860 620V530H1100" stroke="#6f8f8b" stroke-width="10"/>
            </g>
            <g fill="#d9784d"><rect x="694" y="80" width="52" height="28"/><rect x="820" y="414" width="28" height="52"/><rect x="840" y="174" width="28" height="52"/></g>
            <rect x="780" y="290" width="76" height="60" fill="#e9ece8"/><circle cx="804" cy="320" r="6" fill="#10312f"/><circle cx="832" cy="320" r="6" fill="#10312f"/>
            <path d="M930 0L890 100L965 200L905 320L985 420L925 520L970 620H1440V0Z" fill="#0a2220"/>
            <path d="M948 0L908 100L983 200L923 320L1003 420L943 520L988 620H1440V0Z" fill="#cfd5cf"/>
            <g fill="#fff">
                @foreach (range(0, 4) as $r)
                    @foreach (range(0, 3) as $c)
                        @continue($r === 3 && $c === 0)
                        <rect x="{{ 1016 + $c * 126 }}" y="{{ $r * 126 - 2 }}" width="119" height="119"/>
                    @endforeach
                @endforeach
            </g>
            <g transform="rotate(-9 1060 430)"><rect x="1002" y="386" width="119" height="119" fill="#8f9a93"/><rect x="990" y="370" width="119" height="119" fill="#b4552d"/><path d="M990 370h119l-119 119z" fill="#c96a40"/></g>
        </svg>
    </section>

    <section class="on-dark bg-night text-white">
        <div class="wrap pt-16 pb-36 lg:pt-20">
            <h2 class="h2">{{ __('site.home.behind') }}</h2>
            <ul class="pipe">
                @foreach (config('company.service_groups.behind') as $service)
                    <li class="grid gap-x-10 gap-y-1 py-6 md:grid-cols-2">
                        <h3 class="text-xl font-bold"><a class="underline-offset-4 hover:underline" href="{{ route('service', str_replace('_', '-', $service)) }}">{{ __("site.services.$service") }}</a></h3>
                        <p>{{ __("site.desc.$service") }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="broken relative -mt-[70px] bg-plaster">
        <div class="wrap pt-32 pb-16 lg:pb-20">
            <h2 class="h2">{{ __('site.home.seen') }}</h2>
            <ul class="mt-10 grid gap-2 bg-[#bcc4bd] p-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (config('company.service_groups.finish') as $service)
                    <li class="flex">
                        <a href="{{ route('service', str_replace('_', '-', $service)) }}" class="group flex min-h-44 flex-1 flex-col justify-between gap-5 bg-white p-6">
                            <h3 class="text-xl font-bold underline-offset-4 group-hover:underline">{{ __("site.services.$service") }}</h3>
                            <p>{{ __("site.desc.$service") }}</p>
                        </a>
                    </li>
                @endforeach
                <li class="flex lg:translate-x-2 lg:-translate-y-1.5 lg:-rotate-3">
                    <a href="#quote" class="flex min-h-44 flex-1 flex-col justify-between gap-5 bg-copper p-6 text-white hover:bg-ink lg:shadow-[-10px_12px_0_#8f9a93]">
                        <h3 class="text-xl font-bold">{{ __('site.home.many') }}</h3>
                        <p class="font-semibold underline underline-offset-4">{{ __('site.home.many_link') }}</p>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    @if ($projects->isNotEmpty())
        <section class="wrap py-16 lg:py-20">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="h2">{{ __('site.home.work') }}</h2>
                <a href="{{ route('projects') }}" class="font-semibold underline underline-offset-4 hover:text-copper">{{ __('site.home.work_link') }}</a>
            </div>
            <div class="mt-8 grid grid-cols-2 gap-2 lg:h-[46rem] lg:grid-cols-4 lg:grid-rows-2">
                @foreach ($projects as $project)
                    @include('site.partials.photo', ['class' => $loop->first ? 'aspect-[3/4] col-span-2 lg:row-span-2 lg:aspect-auto' : 'aspect-[3/4] lg:aspect-auto'])
                @endforeach
            </div>
        </section>
    @endif

    <section class="bg-plaster">
        <div class="wrap py-16 lg:py-20">
            <h2 class="h2">{{ __('site.home.steps') }}</h2>
            <ol class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (__('site.steps') as [$title, $text])
                    <li class="border-t-4 border-copper pt-5"><h3 class="text-lg font-bold">{{ $title }}</h3><p class="mt-2">{{ $text }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    @include('site.partials.quote', ['service' => ''])
@endsection
