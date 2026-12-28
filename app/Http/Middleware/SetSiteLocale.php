<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/** Langue du site public, lue dans l'URL (/en, /ar, /fr, /de). */
class SetSiteLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Anciennes adresses fausses (?view=site.about&status=200), deja vues par Google.
        if ($request->isMethodSafe() && str_starts_with((string) $request->string('view'), 'site.')) {
            return redirect()->to($request->fullUrlWithoutQuery(['view', 'status']), 301);
        }

        self::apply($request->route('locale'));

        return $next($request);
    }

    /** Une langue inconnue (page 404) donne l'anglais. */
    public static function apply(string $locale): void
    {
        $locale = array_key_exists($locale, config('company.locales')) ? $locale : 'en';
        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);
    }
}
