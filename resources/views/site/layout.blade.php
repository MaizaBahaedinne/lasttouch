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
    <meta property="og:image" content="{{ asset('brand/icon.png') }}">
    <link rel="canonical" href="{{ $alternate($locale) }}">
    @foreach (config('company.locales') as $code => $label)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ $alternate($code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternate('en') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('brand/icon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('brand/icon.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-ink antialiased">
    @include('site.partials.header')
    <main>@yield('content')</main>
    @include('site.partials.footer')
</body>
</html>
