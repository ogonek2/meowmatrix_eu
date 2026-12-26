<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public named routes (home, blog, …) should always generate meowmatrix.eu URLs.
 * CMS routes are registered with an explicit domain, so they keep cms.meowmatrix.eu.
 */
class ConfigureHostUrls
{
    public function handle(Request $request, Closure $next): Response
    {
        $siteRoot = rtrim((string) config('meowmatrix.site_url', config('app.url')), '/');
        if ($siteRoot !== '') {
            URL::forceRootUrl($siteRoot);
        }

        if (config('meowmatrix.force_https') && ! app()->environment('local', 'testing')) {
            URL::forceScheme('https');
        }

        return $next($request);
    }
}
