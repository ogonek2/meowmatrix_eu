<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttpsAndCanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('meowmatrix.force_https')) {
            return $next($request);
        }

        $canonicalHost = strtolower((string) config('meowmatrix.canonical_host'));
        $host = strtolower($request->getHost());
        $needsHttps = ! $request->secure() && ! app()->environment('local', 'testing');
        $needsHost = $canonicalHost !== '' && $host !== $canonicalHost && $host !== 'localhost' && ! str_starts_with($host, '127.');

        if ($needsHttps || $needsHost) {
            $targetHost = $needsHost ? $canonicalHost : $host;
            $url = 'https://'.$targetHost.$request->getRequestUri();

            return redirect()->away($url, 301);
        }

        // Strip trailing slash except root
        $path = $request->getPathInfo();
        if ($path !== '/' && str_ends_with($path, '/')) {
            $qs = $request->getQueryString();
            $url = rtrim($path, '/').($qs ? '?'.$qs : '');

            return redirect($url, 301);
        }

        return $next($request);
    }
}
