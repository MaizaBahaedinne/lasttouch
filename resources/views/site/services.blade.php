@extends('site.layout')

@section('content')
    <section class="wrap py-14 lg:py-20">
        @include('site.partials.breadcrumbs', ['class' => 'mb-5'])
        <h1 class="h1 max-w-4xl">{{ __('seo.overview.title') }}</h1>
        <p class="mt-6 max-w-prose text-lg">{{ __('seo.overview.intro') }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="#quote" class="btn btn-main">{{ __('site.menu.quote') }}</a>
            <a href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}" class="btn btn-line">{{ __('site.whatsapp') }}</a>
        </div>
    </section>

    @foreach (config('company.service_groups') as $group => $services)
        <section @class(['bg-cream' => $loop->first])>
            <div class="wrap py-16 lg:py-20">
                <h2 class="h2">{{ __("seo.overview.$group")[0] }}</h2>
                <p class="mt-4 max-w-prose text-lg">{{ __("seo.overview.$group")[1] }}</p>
                <ul class="mt-10 grid gap-x-10 md:grid-cols-2">
                    @foreach ($services as $service)
                        <li class="border-t border-main/25 py-6">
                            <h3 class="text-xl font-bold"><a href="{{ route('service', str_replace('_', '-', $service)) }}" class="underline underline-offset-4">{{ __("site.services.$service") }}</a></h3>
                            <p class="mt-2">{{ implode(', ', __("site.items.$service")) }}.</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endforeach

    @include('site.partials.quote', ['service' => ''])
@endsection
