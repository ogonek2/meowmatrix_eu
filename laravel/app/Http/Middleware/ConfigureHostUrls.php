<?php

namespace App\Http\Middleware;

use App\Support\Host;
use App\Support\Market;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public named routes should generate URLs for the current market host
 * (meowmatrix.eu or pl/nl/ie/se.meowmatrix.eu). CMS stays on its own domain.
 */
class ConfigureHostUrls
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Host::isCmsRequest($request)) {
            $cmsRoot = rtrim((string) config('meowmatrix.cms_url', ''), '/');
            if ($cmsRoot !== '') {
                URL::forceRootUrl($cmsRoot);
            }
        } else {
            $marketRoot = rtrim(Market::url('/'), '/');
            if ($marketRoot !== '') {
                URL::forceRootUrl($marketRoot);
                // Keep config site_url aligned for helpers that read it this request
                config(['meowmatrix.site_url' => $marketRoot]);
            }
        }

        if (config('meowmatrix.force_https') && ! app()->environment('local', 'testing')) {
            URL::forceScheme('https');
        }

        return $next($request);
    }
}
