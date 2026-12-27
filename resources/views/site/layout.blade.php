@php
    $locale = app()->getLocale();
    $dir = in_array($locale, config('company.rtl_locales')) ? 'rtl' : 'ltr';
    $alternate = fn (string $code) => route(Route::currentRouteName(), [...Route::current()->parameters(), 'locale' => $code]);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('company.name') }}</title>
    <meta name="description" content="@yield('description')">
    <meta property="og:title" content="@yield('title') | {{ config('company.name') }}">
    <meta property="og:description" content="@yield('description')">
    <meta property="og:image" content="{{ asset('brand/icon.png').'?v=2' }}">
    @yield('head')
    <link rel="canonical" href="{{ $alternate($locale) }}">
    @foreach (config('company.locales') as $code => $label)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ $alternate($code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternate('en') }}">
    <link rel="icon" href="{{ asset('favicon.ico').'?v=2' }}" sizes="32x32">
    <link rel="icon" href="{{ asset('brand/icon.svg').'?v=2' }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('brand/icon.png').'?v=2' }}">
    <script>if (localStorage.motion === 'on' || (localStorage.motion !== 'off' && !matchMedia('(prefers-reduced-motion: reduce)').matches)) document.documentElement.classList.add('motion')</script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-clip bg-ivory font-sans text-olive antialiased">
    @include('site.partials.header')
    <main>@yield('content')</main>
    @include('site.partials.footer')
    <dialog class="viewer on-dark" aria-label="{{ __('site.menu.projects') }}">
        <img alt="" class="max-h-[78svh] max-w-[92vw] rounded-tr-tile object-contain">
        <p class="mt-4 text-center font-semibold" aria-live="polite"></p>
        <div class="mt-4 flex justify-center gap-3">
            <button type="button" data-previous class="btn btn-line px-5 py-2.5" aria-label="{{ __('site.motion.previous') }}"><span class="inline-block rtl:-scale-x-100">&larr;</span></button>
            <button type="button" data-close class="btn btn-main px-5 py-2.5">{{ __('site.motion.close') }}</button>
            <button type="button" data-next class="btn btn-line px-5 py-2.5" aria-label="{{ __('site.motion.next') }}"><span class="inline-block rtl:-scale-x-100">&rarr;</span></button>
        </div>
    </dialog>
</body>
</html>
