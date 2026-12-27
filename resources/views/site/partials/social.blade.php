{{-- Pages officielles : COMPANY_PROFILES dans .env. L'icone est choisie d'apres l'adresse ; rien ne s'affiche si c'est vide. --}}
@php
    $networks = [
        'facebook.com' => ['Facebook', '<path d="M14.5 21v-7.5h2.8l.5-3.3h-3.3V8.2c0-1 .4-1.7 1.8-1.7h1.6V3.6c-.6-.1-1.4-.2-2.3-.2-2.7 0-4.4 1.6-4.4 4.4v2.4H8.3v3.3h2.9V21z" fill="currentColor"/>'],
        'instagram.com' => ['Instagram', '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="4"/><circle cx="16.8" cy="7.2" r="1.1" fill="currentColor" stroke="none"/>'],
        'linkedin.com' => ['LinkedIn', '<path d="M6 10v9M11 19v-9M11 14.500c0-2.700 1.400-4.300 3.500-4.300S18 11.600 18 14.200V19" stroke-width="3"/><circle cx="6" cy="5.800" r="1.900" fill="currentColor" stroke="none"/>'],
        'tiktok.com' => ['TikTok', '<path d="M13.500 3.500v11.700a3.800 3.800 0 1 1-3.800-3.800M13.500 4c.3 2.700 2.200 4.600 5 4.800" stroke-width="2.800"/>'],
        'youtube.com' => ['YouTube', '<rect x="2.500" y="5.500" width="19" height="13" rx="4"/><path d="m10.200 9.300 4.800 2.700-4.800 2.700z" fill="currentColor"/>'],
        'x.com' => ['X', '<path d="M4.500 4h3.300l11.700 16h-3.300zM19 4l-6.300 7M10.800 13.500 5 20"/>'],
        'google' => ['Google Maps', '<path d="M12 21s6.500-6.300 6.500-11.200a6.500 6.500 0 0 0-13 0C5.500 14.700 12 21 12 21z"/><circle cx="12" cy="9.800" r="2.300"/>'],
    ];
    $aliases = ['fb.com' => 'facebook.com', 'twitter.com' => 'x.com', 'youtu.be' => 'youtube.com', 'goo.gl' => 'google', 'g.page' => 'google', 'share.google' => 'google'];
    $links = [];
    foreach (config('company.profiles') as $url) {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        foreach ([...$networks, ...$aliases] as $domain => $network) {
            $found = $domain === 'google' ? preg_match('~(^|\.)google\.[a-z.]+$~', $host) : ($host === $domain || str_ends_with($host, ".$domain"));
            if ($found) {
                $links[] = [$url, ...(is_array($network) ? $network : $networks[$network])];
                break;
            }
        }
    }
@endphp
@if ($links)
    <ul class="mt-5 flex flex-wrap gap-3" aria-label="{{ __('site.social') }}">
        @foreach ($links as [$url, $label, $icon])
            <li><a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}" title="{{ $label }}" class="grid size-11 place-items-center rounded-tr-xl border border-ivory/40 transition-colors hover:bg-ivory hover:text-main"><svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg></a></li>
        @endforeach
    </ul>
@endif
