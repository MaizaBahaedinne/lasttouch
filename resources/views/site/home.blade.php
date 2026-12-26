@extends('site.layout')

@section('title', __('site.title'))
@section('description', __('site.intro'))

@section('content')
    <section class="bg-plaster">
        <div class="grid md:grid-cols-2">
            <div class="self-center px-5 py-12 md:py-20 xl:ps-[calc((100vw-72rem)/2+1.25rem)]">
                <h1 class="text-3xl leading-tight font-bold text-balance lg:text-5xl lg:leading-tight">{{ __('site.title') }}</h1>
                <p class="mt-5 max-w-prose text-lg">{{ __('site.intro') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}" class="border-2 border-copper bg-copper px-6 py-3 font-semibold text-white hover:border-ink hover:bg-ink">{{ __('site.whatsapp') }}</a>
                    <a href="tel:{{ config('company.phone') }}" class="border-2 border-ink px-6 py-3 font-semibold hover:bg-ink hover:text-white">{{ __('site.call') }}</a>
                </div>
            </div>

            {{-- Coupe de mur : reseaux, platre, puis carrelage pose sauf le dernier carreau --}}
            <svg viewBox="0 0 600 520" role="img" aria-label="{{ __('site.illustration') }}" preserveAspectRatio="xMidYMid slice" class="h-72 w-full md:h-full rtl:-scale-x-100">
                <rect width="600" height="520" fill="#10312f"/>
                <g fill="none" stroke-linejoin="round">
                    <path d="M60 0V330q0 30 30 30H600M130 0V230q0 30 30 30H600" stroke="#7d3519" stroke-width="26"/>
                    <path d="M56 0V330q0 34 34 34" stroke="#d9784d" stroke-width="7"/>
                    <path d="M126 0V230q0 34 34 34" stroke="#d9784d" stroke-width="7"/>
                    <path d="M0 440H600M200 0V130H600" stroke="#6f8f8b" stroke-width="10"/>
                </g>
                <g fill="#d9784d"><rect x="38" y="150" width="44" height="24"/><rect x="108" y="90" width="44" height="24"/></g>
                <path d="M250 0L215 90L265 170L225 270L280 350L240 430L275 520H600V0Z" fill="#0a2220"/>
                <path d="M264 0L229 90L279 170L239 270L294 350L254 430L289 520H600V0Z" fill="#cfd5cf"/>
                <g fill="#fff">
                    @foreach ([0, 1, 2, 3, 4] as $row)
                        @foreach ([0, 1, 2] as $col)
                            @continue($row === 3 && $col === 0)
                            <rect x="{{ 330 + $col * 104 }}" y="{{ $row * 104 + 4 }}" width="98" height="98"/>
                        @endforeach
                    @endforeach
                </g>
                <g transform="rotate(-9 370 370)">
                    <rect x="316" y="330" width="98" height="98" fill="#8f9a93"/>
                    <rect x="306" y="318" width="98" height="98" fill="#b4552d"/>
                    <path d="M306 318h98l-98 98z" fill="#c96a40"/>
                </g>
            </svg>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-5 py-14">
        <h2 class="text-2xl font-bold">{{ __('site.services_title') }}</h2>
        <ul class="mt-6 grid gap-x-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('company.services') as $service)
                <li class="border-t border-ink/20 py-5 font-semibold">{{ __('site.services.'.$service) }}</li>
            @endforeach
        </ul>
    </section>

    <section class="bg-plaster">
        <div class="mx-auto max-w-6xl px-5 py-14">
            <h2 class="text-2xl font-bold">{{ __('site.contact_title') }}</h2>
            <address class="mt-5 space-y-2 not-italic">
                <p>{{ __('site.address') }}</p>
                <p><a class="underline underline-offset-4" href="tel:{{ config('company.phone') }}"><bdi dir="ltr">{{ config('company.phone_display') }}</bdi></a></p>
                <p><a class="underline underline-offset-4" href="mailto:{{ config('company.email') }}"><bdi>{{ config('company.email') }}</bdi></a></p>
            </address>
        </div>
    </section>
@endsection
