<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use App\Support\Host;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

/**
 * Permanent path redirects (service slug renames, etc.). Same-host only so
 * country hosts never bounce to another market accidentally.
 */
class ApplyPathRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Host::isCmsRequest($request) || ! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        if (! Schema::hasTable('redirects')) {
            return $next($request);
        }

        $from = Redirect::normalizePath($request->getPathInfo() ?: '/');
        if ($from === '/') {
            return $next($request);
        }

        $map = Cache::remember('mm.path_redirects', 300, function () {
            return Redirect::query()
                ->active()
                ->get(['from_path', 'to_path', 'status_code'])
                ->mapWithKeys(fn (Redirect $r) => [
                    Redirect::normalizePath($r->from_path) => [
                        'to' => Redirect::normalizePath($r->to_path),
                        'status' => (int) $r->status_code ?: 301,
                    ],
                ])
                ->all();
        });

        if (! isset($map[$from])) {
            return $next($request);
        }

        $target = $map[$from]['to'];
        $status = $map[$from]['status'];

        // Avoid trivial self-redirects / one-hop chains when already final
        $hops = 0;
        while (isset($map[$target]) && $hops < 3) {
            $target = $map[$target]['to'];
            $hops++;
        }

        if ($target === $from) {
            return $next($request);
        }

        $qs = $request->getQueryString();

        return redirect($target.($qs ? '?'.$qs : ''), $status);
    }
}
