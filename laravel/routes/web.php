<?php

use App\Http\Middleware\EnsurePublicHost;
use App\Support\Host;
use App\Support\Locale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
| Public site + EU CMS routing.
|
| When CMS_HOST is set (production):
|   - Public host serves the site; /admin* redirects to the CMS subdomain.
|   - CMS host (cms.meowmatrix.eu) serves the admin UI at the domain root.
|   - /admin and /admin/{path} on the CMS host 301 to / and /{path} (fixes
|     https://cms.meowmatrix.eu/admin/login → 404).
|
| When CMS_HOST is empty (local / tests):
|   - Site + /admin on the same host (unchanged developer UX).
*/

$cmsHost = Host::cmsHost();

if ($cmsHost !== '') {
    Route::domain($cmsHost)->name('admin.')->group(base_path('routes/cms.php'));

    Route::domain($cmsHost)->group(function () {
        // Legacy /admin* URLs on the CMS host → root-mounted admin paths
        Route::get('/admin', function (Request $request) {
            $url = Host::cmsUrl('/');
            $qs = $request->getQueryString();
            if ($qs) {
                $url .= (str_contains($url, '?') ? '&' : '?').$qs;
            }

            return redirect()->away($url, 301);
        });

        Route::get('/admin/{path}', function (string $path, Request $request) {
            $url = Host::cmsUrl('/'.ltrim($path, '/'));
            $qs = $request->getQueryString();
            if ($qs) {
                $url .= (str_contains($url, '?') ? '&' : '?').$qs;
            }

            return redirect()->away($url, 301);
        })->where('path', '.*');

        Route::get('/robots.txt', function () {
            $body = "User-agent: *\nDisallow: /\n";

            return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
        });
    });

    Route::middleware([EnsurePublicHost::class])->group(function () {
        Locale::registerPublicRoutes();

        // Explicit /admin → CMS root (preserve query string)
        Route::any('/admin', function (Request $request) {
            $url = Host::cmsUrl('/');
            $qs = $request->getQueryString();
            if ($qs) {
                $url .= (str_contains($url, '?') ? '&' : '?').$qs;
            }

            return redirect()->away($url, 301);
        });

        // /admin/login → https://cms…/login etc. ($path defaults when absent)
        Route::any('/admin/{path?}', function (?string $path = null, Request $request) {
            $mapped = Host::publicAdminPathToCmsPath('/admin/'.ltrim((string) $path, '/'));
            $url = Host::cmsUrl($mapped);
            $qs = $request->getQueryString();
            if ($qs) {
                $url .= (str_contains($url, '?') ? '&' : '?').$qs;
            }

            return redirect()->away($url, 301);
        })->where('path', '.*');
    });
} else {
    Locale::registerPublicRoutes();

    Route::prefix('admin')->name('admin.')->group(base_path('routes/cms.php'));
}
