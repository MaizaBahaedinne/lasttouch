<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\HtmlString;

/** Titres, descriptions et fiche entreprise (schema.org) lus par les moteurs de recherche. */
class Seo
{
    /** Cle de la page : nom de la route, ou le service affiche. */
    public static function page(): string
    {
        $service = Route::current()?->parameter('service');

        return $service ? str_replace('-', '_', $service) : (string) Route::currentRouteName();
    }

    /** @return array{0: string, 1: string}|null titre et description */
    public static function meta(): ?array
    {
        $meta = __('seo.meta')[self::page()] ?? null;

        return is_array($meta) ? $meta : null;
    }

    /** @return list<array{0: string, 1: string}> */
    public static function questions(): array
    {
        return __('seo.questions')[self::page()] ?? [];
    }

    public static function jsonLd(): HtmlString
    {
        $page = self::page();
        $url = url()->current();
        $home = route('home');
        $isService = in_array($page, config('company.services'), true);
        $business = ['@id' => url('/').'#business'];
        [$title, $description] = self::meta() ?? [config('company.name'), ''];

        $graph = [
            [
                '@type' => 'HomeAndConstructionBusiness', ...$business,
                'name' => config('company.name'),
                'alternateName' => ['اللمسة الأخيرة', 'Last Touch Dubai'],
                'legalName' => config('company.legal_name'),
                'url' => url('/en'),
                'logo' => asset('brand/icon.png'),
                'image' => asset('brand/og-en.png'),
                'description' => __('seo.meta')['home'][1],
                'telephone' => config('company.phone'),
                'email' => config('company.email'),
                'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Office S1-132, Dubai Investment Park First',
                    'addressLocality' => 'Dubai', 'addressRegion' => 'Dubai', 'addressCountry' => 'AE'],
                'areaServed' => ['@type' => 'Country', 'name' => 'United Arab Emirates'],
                'identifier' => ['@type' => 'PropertyValue', 'name' => 'Dubai commercial licence', 'value' => config('company.license_number')],
                'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => __('site.services_title'), 'itemListElement' => array_map(fn (string $s) => [
                    '@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => __("site.services.$s"), 'url' => self::serviceUrl($s)],
                ], config('company.services'))],
                ...(config('company.profiles') ? ['sameAs' => config('company.profiles')] : []),
            ],
            ['@type' => 'WebSite', '@id' => url('/').'#website', 'name' => config('company.name'), 'url' => url('/en'),
                'inLanguage' => array_keys(config('company.locales')), 'publisher' => $business],
            ['@type' => 'WebPage', '@id' => $url, 'url' => $url, 'name' => $title, 'description' => $description,
                'inLanguage' => app()->getLocale(), 'isPartOf' => ['@id' => url('/').'#website'], 'about' => $business],
        ];
        if ($page !== 'home') {
            $name = $isService ? __("site.services.$page") : (__('site.menu')[$page] ?? $title);
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __('seo.home'), 'item' => $home],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $name, 'item' => $url],
            ]];
        }
        if ($isService) {
            $graph[] = ['@type' => 'Service', 'name' => __("site.services.$page"), 'description' => __("seo.detail.$page"), 'url' => $url,
                'provider' => $business, 'areaServed' => ['@type' => 'Country', 'name' => 'United Arab Emirates'],
                'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => __('site.service.includes'), 'itemListElement' => array_map(
                    fn (string $item) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $item]], __("site.items.$page"))]];
        }
        if ($questions = self::questions()) {
            $graph[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn (array $qa) => [
                '@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]],
            ], $questions)];
        }

        return new HtmlString('<script type="application/ld+json">'.json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR,
        ).'</script>');
    }

    private static function serviceUrl(string $service): string
    {
        return route('service', ['service' => str_replace('_', '-', $service)]);
    }
}
