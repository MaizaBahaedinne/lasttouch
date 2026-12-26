<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Langue de la gestion : preference de l'utilisateur, sinon celle du navigateur. */
class SetPanelLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale(
            $request->user()?->locale
                ?? $request->getPreferredLanguage(array_keys(config('company.locales')))
        );

        return $next($request);
    }
}
