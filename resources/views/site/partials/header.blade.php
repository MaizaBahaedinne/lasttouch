@php
    $links = ['projects', 'about', 'contact'];
    $current = Route::currentRouteName();
    $here = App\Support\Seo::localized(...);
    $locales = config('company.locales');
    $slug = fn (string $service) => str_replace('_', '-', $service);
@endphp
<header class="sticky top-0 z-30 border-b border-main/15 bg-ivory">
    <div class="wrap relative flex h-20 items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="-ms-2 shrink-0">
            <img src="{{ asset('brand/logo.svg').'?v=5' }}" alt="{{ $locale === 'ar' ? 'اللمسة الأخيرة' : config('company.name') }}" width="199" height="56" class="h-12 w-auto sm:h-14">
        </a>

        <nav class="hidden items-center gap-5 whitespace-nowrap lg:flex xl:gap-8" aria-label="{{ __('site.menu.open') }}">
            <details>
                <summary class="nav-link" @if (in_array($current, ['service', 'services'])) aria-current="true" @endif>{{ __('site.menu.services') }}<span class="chevron"></span></summary>
                <div class="panel start-1/2 grid w-[44rem] whitespace-normal -translate-x-1/2 grid-cols-2 gap-10 p-8 rtl:translate-x-1/2">
                    @foreach (config('company.service_groups') as $group => $services)
                        <div>
                            <p class="border-b-2 border-accent pb-3 text-lg font-bold">{{ __("site.groups.$group") }}</p>
                            <ul class="mt-3">
                                @foreach ($services as $service)
                                    <li><a href="{{ route('service', $slug($service)) }}" class="block py-2 hover:underline hover:underline-offset-4">{{ __("site.services.$service") }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                    <a href="{{ route('services') }}" class="col-span-2 -mt-4 justify-self-start font-semibold underline underline-offset-4">{{ __('seo.all_services') }}</a>
                </div>
            </details>
            @foreach ($links as $link)
                <a href="{{ route($link) }}" class="nav-link" @if ($current === $link) aria-current="page" @endif>{{ __("site.menu.$link") }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-4 whitespace-nowrap lg:flex xl:gap-6">
            <details class="relative">
                <summary class="nav-link" aria-label="{{ __('site.menu.language') }}: {{ $locales[$locale] }}">{{ $locales[$locale] }}<span class="chevron"></span></summary>
                <ul class="panel end-0 min-w-40 py-2">
                    @foreach ($locales as $code => $label)
                        <li><a href="{{ $here($code) }}" lang="{{ $code }}" data-language="{{ $code }}" class="block px-5 py-2 hover:bg-cream aria-current:font-bold" @if ($code === $locale) aria-current="true" @endif>{{ $label }}</a></li>
                    @endforeach
                </ul>
            </details>
            <a href="{{ route('contact') }}#quote" class="btn btn-main px-5 py-2.5">{{ __('site.menu.quote') }}</a>
        </div>

        <details class="lg:hidden">
            <summary class="flex items-center gap-3 py-3 font-semibold">
                {{ __('site.menu.open') }}
                <svg viewBox="0 0 24 18" width="24" height="18" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M0 2h24M0 9h24M0 16h24"/></svg>
            </summary>
            <nav class="absolute inset-x-0 top-full max-h-[calc(100dvh-5rem)] overflow-y-auto border-t border-main/15 bg-ivory px-5 pt-2 pb-8 shadow-2xl shadow-main/30" aria-label="{{ __('site.menu.open') }}">
                <details class="border-b border-main/20">
                    <summary class="flex items-center justify-between py-4 text-lg font-semibold">{{ __('site.menu.services') }}<span class="chevron me-1"></span></summary>
                    @foreach (config('company.service_groups') as $group => $services)
                        <p class="mt-1 font-bold">{{ __("site.groups.$group") }}</p>
                        <ul class="pb-3">
                            @foreach ($services as $service)
                                <li><a href="{{ route('service', $slug($service)) }}" class="block py-2.5">{{ __("site.services.$service") }}</a></li>
                            @endforeach
                        </ul>
                    @endforeach
                    <a href="{{ route('services') }}" class="block pb-4 font-semibold underline underline-offset-4">{{ __('seo.all_services') }}</a>
                </details>
                @foreach ($links as $link)
                    <a href="{{ route($link) }}" class="block border-b border-main/20 py-4 text-lg font-semibold aria-current:underline aria-current:underline-offset-8" @if ($current === $link) aria-current="page" @endif>{{ __("site.menu.$link") }}</a>
                @endforeach
                <a href="{{ route('contact') }}#quote" class="btn btn-main mt-6 block">{{ __('site.menu.quote') }}</a>
                <ul class="mt-5 grid grid-cols-4 text-center text-sm">
                    @foreach ($locales as $code => $label)
                        <li><a href="{{ $here($code) }}" lang="{{ $code }}" data-language="{{ $code }}" class="block border-b-2 border-transparent py-3 aria-current:border-main aria-current:font-bold" @if ($code === $locale) aria-current="true" @endif>{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </details>
    </div>
</header>
