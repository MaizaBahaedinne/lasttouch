@extends('site.layout')

@section('title', __('brand.title'))
@section('description', __('brand.intro'))
@section('head')<meta name="robots" content="noindex">@endsection

@php
    $file = fn (string $path) => asset("brand/$path").'?v=2';
    $logos = [
        'logo' => ['sizes' => [2000, 1000, 500, 250], 'min' => '120 px / 30 mm', 'img' => 'w-full max-w-[22rem]', 'ratio' => 'min-h-52'],
        'stacked' => ['name' => 'logo-stacked', 'sizes' => [1200, 600, 300], 'min' => '90 px / 22 mm', 'img' => 'h-44', 'ratio' => 'min-h-64'],
        'mark' => ['sizes' => [1024, 512, 192, 64], 'min' => '16 px / 5 mm', 'img' => 'h-24', 'ratio' => 'min-h-52'],
    ];
    $variants = ['color' => ['', 'bg-ivory border border-olive/20'], 'white' => ['-white', 'bg-olive'], 'mono' => ['-mono', 'bg-white border border-olive/20']];
    $colors = [
        ['#414C3C', '65, 76, 60', '14, 0, 21, 70', 'bg-olive text-ivory on-dark'],
        ['#A39780', '163, 151, 128', '0, 7, 21, 36', 'bg-taupe'],
        ['#D8CBB7', '216, 203, 183', '0, 6, 15, 15', 'bg-sand'],
        ['#F5F1E9', '245, 241, 233', '0, 2, 5, 4', 'bg-ivory border border-olive/20'],
    ];
    $luminance = function (string $hex) {
        [$r, $g, $b] = array_map(fn ($c) => ($c = hexdec($c) / 255) <= .04045 ? $c / 12.92 : (($c + .055) / 1.055) ** 2.4, str_split(ltrim($hex, '#'), 2));
        return .2126 * $r + .7152 * $g + .0722 * $b;
    };
    $contrast = function (int $text, int $back) use ($colors, $luminance) {
        $pair = [$luminance($colors[$text][0]), $luminance($colors[$back][0])];
        return (max($pair) + .05) / (min($pair) + .05);
    };
@endphp

@section('content')
    <section class="wrap py-14 lg:py-20">
        <h1 class="h1 max-[22rem]:text-3xl">{{ __('brand.title') }}</h1>
        <p class="mt-5 max-w-prose text-lg">{{ __('brand.intro') }}</p>
        <a href="{{ $file('last-touch-logos.zip') }}" download class="btn btn-main mt-8">{{ __('brand.all') }}</a>
    </section>

    <section class="wrap pb-20">
        <h2 class="h2">{{ __('brand.logos') }}</h2>
        @foreach ($logos as $key => $logo)
            @php($name = $logo['name'] ?? $key)
            <div class="mt-12">
                <h3 class="text-xl font-bold">{{ __("brand.$key") }}</h3>
                <p class="mt-1">{{ __("brand.{$key}_use") }}</p>
                <ul class="mt-5 grid gap-5 md:grid-cols-3">
                    @foreach ($variants as $variant => [$suffix, $back])
                        <li>
                            <div class="grid {{ $logo['ratio'] }} {{ $back }} place-items-center p-5"><img src="{{ $file("$name$suffix.svg") }}" alt="{{ __("brand.$key") }}, {{ __("brand.$variant") }}" class="{{ $logo['img'] }}"></div>
                            <p class="mt-3"><strong>{{ __("brand.$variant") }}{{ app()->getLocale() === "fr" ? " :" : ":" }}</strong> {{ __("brand.{$variant}_use") }}</p>
                            <p class="mt-1 flex gap-5 font-semibold underline underline-offset-4" dir="ltr"><a class="py-1" href="{{ $file("$name$suffix.svg") }}" download>SVG</a><a class="py-1" href="{{ $file("png/$name$suffix-{$logo['sizes'][0]}.png") }}" download>PNG</a></p>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
        <div class="mt-12 flex flex-wrap items-center gap-8">
            <img src="{{ $file('icon.svg') }}" alt="{{ __('brand.icon') }}" class="size-36 rounded-3xl">
            <img src="{{ $file('icon.svg') }}" alt="" class="size-24 rounded-full">
            <div class="max-w-md">
                <h3 class="text-xl font-bold">{{ __('brand.icon') }}</h3>
                <p class="mt-1">{{ __('brand.icon_use') }}</p>
                <p class="mt-1 flex gap-5 font-semibold underline underline-offset-4" dir="ltr"><a class="py-1" href="{{ $file('icon.svg') }}" download>SVG</a><a class="py-1" href="{{ $file('png/icon-1024.png') }}" download>PNG</a></p>
            </div>
        </div>
    </section>

    <section class="bg-sand">
        <div class="wrap py-16 lg:py-24">
            <h2 class="h2">{{ __('brand.sizes') }}</h2>
            <p class="mt-5 max-w-prose text-lg">{{ __('brand.sizes_text') }}</p>
            <div class="mt-8 overflow-x-auto">
                <table class="w-full text-start [&_td]:border-t [&_td]:border-olive/30 [&_td]:py-4 [&_td]:pe-6 [&_td]:align-top [&_th]:pe-6 [&_th]:pb-3 [&_th]:text-start">
                    <thead><tr><th>{{ __('brand.use') }}</th><th>{{ __('brand.width') }}</th><th>{{ __('brand.minimum') }}</th></tr></thead>
                    <tbody>
                        @foreach ([...$logos, 'icon' => ['sizes' => [1024, 512, 192], 'min' => '16 px']] as $key => $logo)
                            @php($name = $logo['name'] ?? $key)
                            <tr>
                                <td class="font-semibold">{{ __("brand.$key") }}</td>
                                <td><span class="flex flex-wrap gap-x-5 gap-y-2">@foreach ($logo['sizes'] as $size)<a class="whitespace-nowrap underline underline-offset-4" dir="ltr" href="{{ $file("png/$name-$size.png") }}" download>{{ $size }} × {{ round($size * (['logo' => 140 / 498.4, 'stacked' => 1094 / 1200][$key] ?? 1)) }}</a>@endforeach</span></td>
                                <td class="whitespace-nowrap"><bdi dir="ltr">{{ $logo['min'] }}</bdi></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-12 grid grid-cols-1 gap-10 lg:grid-cols-2">
                <div>
                    <h3 class="text-xl font-bold">{{ __('brand.real') }}</h3>
                    <div class="mt-5 flex flex-wrap items-end gap-6 bg-ivory p-6">
                        @foreach ([320, 200, 120] as $size)<img src="{{ $file('logo.svg') }}" alt="" style="width:{{ $size }}px" class="max-w-full">@endforeach
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-bold">{{ __('brand.space') }}</h3>
                    <div class="mt-5 bg-ivory p-6" dir="ltr">
                        <div class="relative mx-auto max-w-md">
                            <img src="{{ $file('logo.svg') }}" alt="" class="w-full">
                            <svg viewBox="0 0 498.4 140" class="absolute inset-0 h-full w-full" fill="none" aria-hidden="true">
                                <path d="M.5.5h497.400v139H.5z" stroke="#414c3c" stroke-dasharray="5 4"/><path d="M20 20h458.400v100H20z" stroke="#a39780"/>
                                <path fill-rule="evenodd" d="M0 0h498.400v140H0zM20 20v100h458.400V20z" fill="#a39780" fill-opacity=".28"/>
                                <g fill="#414c3c" font-size="13" font-weight="700" text-anchor="middle"><text x="249" y="14">x</text><text x="249" y="134">x</text><text x="10" y="74">x</text><text x="488" y="74">x</text></g>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4">{{ __('brand.space_text') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="wrap py-16 lg:py-24">
        <h2 class="h2">{{ __('brand.colors') }}</h2>
        <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($colors as $i => [$hex, $rgb, $cmyk, $class])
                <li class="{{ $class }} flex min-h-80 flex-col rounded-tr-tile p-6">
                    <h3 class="text-xl font-bold">{{ __('brand.names')[$i] }}</h3>
                    <p class="mt-2">{{ __('brand.roles')[$i] }}</p>
                    <dl class="mt-auto grid grid-cols-[auto_1fr] gap-x-4 pt-6" dir="ltr"><dt>HEX</dt><dd class="font-semibold">{{ $hex }}</dd><dt>RGB</dt><dd>{{ $rgb }}</dd><dt>CMYK</dt><dd>{{ $cmyk }}</dd></dl>
                    <button type="button" data-copy="{{ $hex }}" data-done="{{ __('brand.copied') }}" aria-label="{{ __('brand.copy') }} {{ $hex }}" class="mt-3 cursor-pointer self-start py-1 font-semibold underline underline-offset-4">{{ __('brand.copy') }}</button>
                </li>
            @endforeach
        </ul>
        <p class="mt-5 max-w-prose">{{ __('brand.cmyk') }}</p>

        <h3 class="mt-14 text-xl font-bold">{{ __('brand.balance') }}</h3>
        <div class="mt-5 flex h-24 border border-olive/20 font-semibold">
            @foreach ([[3, 50], [0, 25], [2, 15], [1, 10]] as [$i, $part])<div class="{{ explode(' ', $colors[$i][3])[0] }} {{ $i === 0 ? 'text-ivory' : '' }} grid place-items-center" style="width:{{ $part }}%">{{ $part }}%</div>@endforeach
        </div>

        <h3 class="mt-14 text-xl font-bold">{{ __('brand.readable') }}</h3>
        <ul class="mt-5 grid grid-cols-2 gap-4 lg:grid-cols-6">
            @foreach ([[0, 3], [3, 0], [0, 2], [2, 0], [0, 1], [1, 3]] as [$text, $back])
                @php($ratio = $contrast($text, $back))
                <li><div class="grid h-28 place-items-center border border-olive/20 text-xl font-bold" style="color:{{ $colors[$text][0] }};background:{{ $colors[$back][0] }}">{{ __('brand.sample') }}</div><p class="mt-2 text-sm">{{ __('brand.contrast') }} <bdi dir="ltr">{{ number_format($ratio, 1) }}</bdi>@if ($ratio < 3), <strong>{{ __('brand.avoid') }}</strong>@elseif ($ratio < 4.5), <strong>{{ __('brand.large') }}</strong>@endif</p></li>
            @endforeach
        </ul>
    </section>

    <section class="on-dark bg-olive text-ivory">
        <div class="wrap py-16 lg:py-24">
            <h2 class="h2">{{ __('brand.font') }}</h2>
            <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-2">
                <div>
                    <p class="text-5xl font-bold lg:text-7xl" lang="en" dir="ltr">Alexandria</p>
                    <p class="mt-4 text-4xl leading-normal font-bold lg:text-6xl lg:leading-normal" lang="ar" dir="rtl">اللمسة الأخيرة</p>
                    <p class="mt-6 text-xl break-all" dir="ltr">ABCDEFGHIJKLMNOPQRSTUVWXYZ<br>abcdefghijklmnopqrstuvwxyz<br>àçéèêôù äöüß 0123456789</p>
                    <p class="mt-3 text-xl" lang="ar" dir="rtl">ا ب ت ث ج ح خ د ذ ر ز س ش ص ض ط ظ ع غ ف ق ك ل م ن ه و ي</p>
                </div>
                <div>
                    <p class="max-w-prose text-lg">{{ __('brand.font_text') }}</p>
                    <a href="https://fonts.google.com/specimen/Alexandria" rel="noopener" class="btn btn-main mt-6">{{ __('brand.font_get') }}</a>
                    <ul class="mt-8">
                        @foreach (['font-normal', 'font-semibold', 'font-bold'] as $i => $weight)<li class="border-t border-ivory/25 py-4"><p class="{{ $weight }} text-2xl">{{ __('brand.phrase') }}</p><p class="mt-1 text-sm">{{ __('brand.weights')[$i] }} ({{ [400, 600, 700][$i] }})</p></li>@endforeach
                    </ul>
                    <p>{{ __('brand.fallback') }}</p>
                </div>
            </div>
            <h3 class="mt-14 text-xl font-bold">{{ __('brand.levels') }}</h3>
            <ul class="mt-5">
                @foreach ([[60, 700], [48, 700], [18, 400], [16, 400], [14, 400]] as $i => [$size, $weight])
                    <li class="flex flex-wrap items-baseline justify-between gap-x-8 gap-y-1 border-t border-ivory/25 py-4"><span style="font-size:min({{ $size }}px,9vw);font-weight:{{ $weight }};line-height:1.3">{{ __('brand.level')[$i] }}</span><bdi dir="ltr">{{ $size }} px, {{ $weight }}</bdi></li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="wrap py-16 lg:py-24">
        <h2 class="h2">{{ __('brand.mistakes') }}</h2>
        <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (['scale-x-125 scale-y-75', 'hue-rotate-180 saturate-[8]', '', '-rotate-12'] as $i => $effect)
                <li><div class="{{ $i === 2 ? 'bg-olive' : 'bg-sand' }} grid h-44 place-items-center overflow-hidden"><img src="{{ $file('logo.svg') }}" alt="" class="w-44 {{ $effect }}"></div><p class="mt-3 font-semibold">{{ __('brand.bad')[$i] }}</p></li>
            @endforeach
        </ul>
    </section>
@endsection
