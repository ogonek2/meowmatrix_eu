<?php

namespace App\Http\Middleware;

use App\Support\Host;
use App\Support\Locale;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolve content locale from the leading path segment.
 * Redirect /{defaultLocale}/... → /... on the current market host.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Host::isCmsRequest($request)) {
            return $next($request);
        }

        $path = $request->getPathInfo() ?: '/';
        [$pathLocale, $logical] = Locale::stripPrefix($path);
        $default = Locale::defaultForMarket();

        // /pl/... on a PL-default host → 301 to unprefixed logical path
        if ($pathLocale !== null && $pathLocale === $default && in_array($request->method(), ['GET', 'HEAD'], true)) {
            $qs = $request->getQueryString();

            return redirect($logical.($qs ? '?'.$qs : ''), 301);
        }

        $locale = $pathLocale ?? $default;
        Locale::set($locale, $request);
        view()->share('locale', $locale);
        view()->share('localeLabel', Locale::label($locale));

        return $next($request);
    }
}
