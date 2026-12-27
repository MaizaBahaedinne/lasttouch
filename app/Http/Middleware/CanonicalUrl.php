<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Une seule adresse par page pour Google : https, sans www ni /index.php (301 vers APP_URL). */
class CanonicalUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        $root = rtrim((string) config('app.url'), '/');

        if (app()->isProduction() && str_starts_with($root, 'https://') && $request->isMethodSafe() && ! $request->is('up')) {
            $scheme = $request->headers->get('X-Forwarded-Proto', $request->getScheme());
            if ("$scheme://{$request->getHttpHost()}" !== $root || str_starts_with($request->getRequestUri(), '/index.php')) {
                return redirect()->away($root.preg_replace('~^/index\.php~', '', $request->getRequestUri()), 301);
            }
        }

        return $next($request);
    }
}
