{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@php
    $locales = array_keys(config('company.locales'));
    $pages = [
        ...array_map(fn ($page) => [$page, []], ['home', 'services', 'projects', 'about', 'contact', 'privacy']),
        ...array_map(fn ($service) => ['service', ['service' => str_replace('_', '-', $service)]], config('company.services')),
    ];
@endphp
@foreach ($locales as $locale)
@foreach ($pages as [$name, $parameters])
    <url>
        <loc>{{ route($name, [...$parameters, 'locale' => $locale]) }}</loc>
@foreach ($locales as $other)
        <xhtml:link rel="alternate" hreflang="{{ $other }}" href="{{ route($name, [...$parameters, 'locale' => $other]) }}"/>
@endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route($name, [...$parameters, 'locale' => 'en']) }}"/>
    </url>
@endforeach
@endforeach
</urlset>
