<?php

namespace App\Http\Middleware;

use App\Support\Host;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Site routes are registered without a domain so local/dev keeps working.
 * When a CMS subdomain is configured, bounce accidental public URLs hit on
 * that host over to the canonical public site (shared docroot / storage).
 */
class EnsurePublicHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Host::cmsConfigured() && Host::isCmsRequest($request)) {
            $path = $request->getPathInfo() ?: '/';
            // Always bounce to the EU apex (not a country host, not APP_URL/localhost).
            $base = rtrim((string) config('meowmatrix.site_url', 'https://'.Host::siteHost()), '/');
            if ($base === '' || str_contains($base, 'localhost')) {
                $apex = Host::siteHost() ?: 'meowmatrix.eu';
                $base = 'https://'.$apex;
            }
            $url = $path === '/' ? $base.'/' : $base.'/'.ltrim($path, '/');
            $qs = $request->getQueryString();
            if ($qs) {
                $url .= (str_contains($url, '?') ? '&' : '?').$qs;
            }

            return redirect()->away($url, 301);
        }

        return $next($request);
    }
}
