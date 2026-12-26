{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach (array_keys(config('company.locales')) as $locale)
@foreach (['home', 'projects', 'about', 'contact'] as $page)
    <url><loc>{{ route($page, ['locale' => $locale]) }}</loc></url>
@endforeach
@foreach (config('company.services') as $service)
    <url><loc>{{ route('service', ['locale' => $locale, 'service' => str_replace('_', '-', $service)]) }}</loc></url>
@endforeach
@endforeach
</urlset>
