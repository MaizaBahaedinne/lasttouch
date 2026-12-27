@php
    $name = app()->getLocale() === 'ar' ? 'اللمسة الأخيرة' : config('company.name');
    $locales = config('company.locales');
    $here = fn (string $code) => route(Route::currentRouteName(), [...Route::current()->parameters(), 'locale' => $code]);
    $link = 'block py-1.5 text-ivory/85 underline-offset-4 hover:text-ivory hover:underline';
@endphp
<footer class="on-dark bg-deep text-ivory">
    <div class="wrap">
        <div class="flex flex-col gap-10 py-12 lg:flex-row lg:items-center lg:justify-between lg:py-16">
            <div class="max-w-md">
                <img src="{{ asset('brand/logo-white.svg').'?v=5' }}" alt="{{ config('company.name') }}" width="256" height="72" class="-ms-2.5 h-18 w-auto" loading="lazy">
                <p class="mt-4 text-lg">{{ __('site.intro') }}</p>
                @include('site.partials.social')
            </div>
            <div class="flex flex-col items-start gap-5 lg:items-end">
                <a href="tel:{{ config('company.phone') }}" aria-label="{{ __('site.call') }}: {{ config('company.phone_display') }}" class="text-3xl font-bold whitespace-nowrap underline-offset-8 hover:underline sm:text-4xl xl:text-5xl"><bdi dir="ltr">{{ config('company.phone_display') }}</bdi></a>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="https://wa.me/{{ ltrim(config('company.phone'), '+') }}" class="btn btn-main">{{ __('site.whatsapp') }}</a>
                    <a href="{{ route('contact') }}#quote" class="btn btn-line">{{ __('site.menu.quote') }}</a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-x-6 gap-y-10 border-t border-ivory/20 py-12 lg:grid-cols-[1.3fr_1.2fr_.7fr_1.2fr] lg:gap-x-10">
            @foreach (config('company.service_groups') as $group => $services)
                <nav class="col-span-2 sm:col-span-1" aria-labelledby="footer-{{ $group }}">
                    <h2 id="footer-{{ $group }}" class="mb-3 text-lg font-bold">{{ __("site.groups.$group") }}</h2>
                    <ul>
                        @foreach ($services as $service)
                            <li><a class="{{ $link }}" href="{{ route('service', str_replace('_', '-', $service)) }}">{{ __("site.services.$service") }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
            <nav class="col-span-2 sm:col-span-1" aria-labelledby="footer-company">
                <h2 id="footer-company" class="mb-3 text-lg font-bold">{{ $name }}</h2>
                <ul>
                    @foreach (['projects', 'about', 'contact'] as $page)
                        <li><a class="{{ $link }}" href="{{ route($page) }}">{{ __("site.menu.$page") }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="col-span-2 sm:col-span-1">
                <h2 class="mb-3 text-lg font-bold">{{ __('site.about.office') }}</h2>
                <address class="not-italic">
                    <p class="py-1.5 text-ivory/85">{{ __('site.address') }}</p>
                    <a class="{{ $link }} wrap-anywhere" href="mailto:{{ config('company.email') }}"><bdi>{{ config('company.email') }}</bdi></a>
                </address>
            </div>
        </div>

        <div class="flex flex-col gap-6 border-t border-ivory/20 py-8 text-sm lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-1.5 text-ivory/85">
                <p lang="ar"><bdi>{{ config('company.legal_name_ar') }}</bdi></p>
                <p lang="en"><bdi>{{ config('company.legal_name') }}</bdi></p>
                <p>{{ __('site.license') }} <bdi>{{ config('company.license_number') }}</bdi></p>
            </div>
            <div class="flex flex-col gap-3 lg:items-end">
                <ul class="flex flex-wrap gap-x-5" aria-label="{{ __('site.menu.language') }}">
                    @foreach ($locales as $code => $label)
                        <li><a href="{{ $here($code) }}" lang="{{ $code }}" class="block border-b-2 border-transparent py-1.5 hover:border-ivory/60 aria-current:border-accent aria-current:font-bold" @if ($code === app()->getLocale()) aria-current="true" @endif>{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="flex flex-col gap-2 border-t border-ivory/20 py-6 text-sm sm:flex-row sm:flex-wrap sm:justify-between">
            <p>&copy; <bdi>{{ date('Y') }}</bdi> {{ $name }}. {{ __('site.rights') }}</p>
            <p class="flex flex-wrap gap-x-5"><a href="{{ route('privacy') }}" class="underline-offset-4 hover:underline">{{ __('seo.privacy') }}</a>@if (config('services.google.analytics'))<button type="button" data-cookies class="cursor-pointer underline-offset-4 hover:underline">{{ __('seo.cookies') }}</button>@endif</p>
            <p>{{ __('site.made_by') }} <a href="https://persomy.com" target="_blank" rel="noopener" class="font-bold underline-offset-4 hover:underline"><bdi>Persomy.com</bdi></a> <span class="text-accent" aria-hidden="true">&#9829;&#xFE0E;</span></p>
        </div>
    </div>
</footer>
