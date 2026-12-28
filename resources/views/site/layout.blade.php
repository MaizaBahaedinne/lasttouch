@php
    $locale = app()->getLocale();
    $dir = in_array($locale, config('company.rtl_locales')) ? 'rtl' : 'ltr';
    $alternate = App\Support\Seo::localized(...);
    [$title, $description] = App\Support\Seo::meta() ?? [$__env->yieldContent('title'), $__env->yieldContent('description')];
    $regions = ['en' => 'en_AE', 'ar' => 'ar_AE', 'fr' => 'fr_FR', 'de' => 'de_DE'];
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ config('company.name') }}</title>
    <meta name="description" content="{{ $description }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('company.name') }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    @unless (isset($exception))<meta property="og:url" content="{{ $alternate($locale) }}">@endunless

    <meta property="og:image" content="{{ asset("brand/og-$locale.png") }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ config('company.name') }}: {{ __('seo.og') }}">
    <meta property="og:locale" content="{{ $regions[$locale] }}">
    @foreach (array_diff_key($regions, [$locale => 1]) as $region)
        <meta property="og:locale:alternate" content="{{ $region }}">
    @endforeach
    <meta name="twitter:card" content="summary_large_image">
    @if (config('services.google.verification'))<meta name="google-site-verification" content="{{ config('services.google.verification') }}">@endif
    @foreach (config('services.facebook.verification') as $code)<meta name="facebook-domain-verification" content="{{ $code }}">@endforeach

    @if (config('services.bing.verification'))<meta name="msvalidate.01" content="{{ config('services.bing.verification') }}">@endif
    @yield('head')
    @unless (isset($exception))
    <link rel="canonical" href="{{ $alternate($locale) }}">
    @foreach (config('company.locales') as $code => $label)
        <link rel="alternate" hreflang="{{ $code }}" href="{{ $alternate($code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternate('en') }}">
    {{ App\Support\Seo::jsonLd() }}
    @endunless
    <link rel="icon" href="{{ asset('favicon.ico').'?v=5' }}" sizes="32x32">
    <link rel="icon" href="{{ asset('brand/icon.svg').'?v=5' }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('brand/icon.png').'?v=5' }}">
    <script>if (!matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.add('motion')</script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-clip bg-ivory font-sans text-main antialiased" @isset($service) data-service="{{ $service }}" @endisset>
    @include('site.partials.header')
    <main>@yield('content')</main>
    @include('site.partials.footer')
    @include('site.partials.consent')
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
