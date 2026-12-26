<?php

namespace App\Http\Middleware;

use App\Support\Host;
use App\Support\Market;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttpsAndCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('meowmatrix.force_https') && ! Host::cmsConfigured()) {
            return $this->stripTrailingSlash($request, $next);
        }

        $host = strtolower($request->getHost());
        $siteHost = Host::siteHost();
        $cmsHost = Host::cmsHost();
        $isLoopback = $host === 'localhost' || str_starts_with($host, '127.');
        $skipHttps = app()->environment('local', 'testing') || $isLoopback;

        $isCms = $cmsHost !== '' && Host::hostMatches($host, $cmsHost);
        $isPublic = Host::isAllowedPublicHost($host);
        $wwwTarget = Host::stripWwwMarketHost($host);

        $needsHttps = config('meowmatrix.force_https')
            && ! $request->secure()
            && ! $skipHttps;

        // Never force the CMS host onto a public host.
        $needsHost = false;
        $targetHost = $host;

        if (! $isLoopback && ! $isCms) {
            if ($wwwTarget !== null) {
                $needsHost = true;
                $targetHost = $wwwTarget;
            } elseif ($siteHost !== '' && ! $isPublic) {
                // Unknown hosts → EU apex (preserve CMS separately above)
                $needsHost = true;
                $targetHost = $siteHost;
            }
        }

        if ($needsHttps || $needsHost) {
            $url = 'https://'.$targetHost.$request->getRequestUri();

            return redirect()->away($url, 301);
        }

        return $this->stripTrailingSlash($request, $next);
    }

    private function stripTrailingSlash(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();
        if ($path !== '/' && str_ends_with($path, '/')) {
            $qs = $request->getQueryString();
            $url = rtrim($path, '/').($qs ? '?'.$qs : '');

            return redirect($url, 301);
        }

        return $next($request);
    }
}
