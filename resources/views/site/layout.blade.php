@php
    $locale = app()->getLocale();
    $dir = in_array($locale, config('company.rtl_locales')) ? 'rtl' : 'ltr';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('company.name') }}</title>
    <meta name="description" content="@yield('description')">
    @foreach (config('company.locales') as $code => $label)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ route(Route::currentRouteName(), ['locale' => $code]) }}">
    @endforeach
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('brand/icon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('brand/icon.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-ink antialiased">
    <header class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-5 py-4">
        <a href="{{ route('home') }}" class="-ms-2 shrink-0">
            <img src="{{ asset('brand/logo.svg') }}" alt="{{ $locale === 'ar' ? 'اللمسة الأخيرة' : config('company.name') }}" width="200" height="56" class="h-14 w-auto">
        </a>
        <nav class="-mx-2 flex flex-wrap">
            @foreach (config('company.locales') as $code => $label)
                <a href="{{ route(Route::currentRouteName(), ['locale' => $code]) }}" lang="{{ $code }}"
                    @if ($code === $locale) aria-current="true" @endif
                    class="px-2 py-3 text-sm underline-offset-8 hover:underline aria-current:font-semibold aria-current:underline">{{ $label }}</a>
            @endforeach
        </nav>
    </header>
    <main>@yield('content')</main>
    <footer class="bg-ink text-white">
        <div class="mx-auto flex max-w-6xl flex-col items-start gap-2 px-5 py-8 text-sm">
            <p lang="ar" dir="rtl">{{ config('company.legal_name_ar') }}</p>
            <p lang="en" dir="ltr">{{ config('company.legal_name') }}</p>
            <p>{{ __('site.license') }} <bdi>{{ config('company.license_number') }}</bdi></p>
        </div>
    </footer>
</body>
</html>
