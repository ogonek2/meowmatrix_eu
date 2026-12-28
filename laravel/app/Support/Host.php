<?php

namespace App\Support;

use Illuminate\Http\Request;

final class Host
{
    public static function cmsConfigured(): bool
    {
        return self::cmsHost() !== '';
    }

    public static function cmsHost(): string
    {
        return strtolower(trim((string) config('meowmatrix.cms_host', '')));
    }

    public static function siteHost(): string
    {
        $configured = strtolower(trim((string) config('meowmatrix.canonical_host', '')));
        if ($configured !== '') {
            return $configured;
        }

        $fromUrl = parse_url((string) config('meowmatrix.site_url', ''), PHP_URL_HOST);

        return strtolower((string) $fromUrl);
    }

    public static function cmsUrl(string $path = '/'): string
    {
        $base = rtrim((string) config('meowmatrix.cms_url', ''), '/');
        if ($base === '') {
            $host = self::cmsHost();
            $base = $host !== '' ? 'https://'.$host : rtrim((string) config('app.url'), '/').'/admin';
        }

        $path = '/'.ltrim($path, '/');

        return $path === '/' ? $base.'/' : $base.$path;
    }

    public static function isCmsRequest(?Request $request = null): bool
    {
        $request ??= request();
        $cmsHost = self::cmsHost();
        if ($cmsHost === '') {
            return false;
        }

        return self::hostMatches($request->getHost(), $cmsHost);
    }

    public static function isSiteRequest(?Request $request = null): bool
    {
        $request ??= request();
        if (! self::cmsConfigured()) {
            return true;
        }

        return ! self::isCmsRequest($request);
    }

    public static function hostMatches(string $host, string $expected): bool
    {
        return strtolower($host) === strtolower($expected);
    }

    public static function isWwwOfSite(string $host): bool
    {
        $site = self::siteHost();

        return $site !== '' && strtolower($host) === 'www.'.$site;
    }

    /**
     * True when the request host is a configured public site host
     * (apex EU or a country subdomain such as pl.meowmatrix.eu).
     */
    public static function isAllowedPublicHost(string $host): bool
    {
        return Market::isPublicHost($host);
    }

    /**
     * www.<market-host> → apex market host (without www).
     */
    public static function stripWwwMarketHost(string $host): ?string
    {
        $host = strtolower($host);
        if (! str_starts_with($host, 'www.')) {
            return null;
        }

        $without = substr($host, 4);
        foreach (Market::all() as $market) {
            $marketHost = strtolower((string) ($market['host'] ?? ''));
            if ($marketHost !== '' && $without === $marketHost) {
                return $marketHost;
            }
        }

        return null;
    }

    /**
     * Map a public /admin/... path to a CMS-root path.
     * /admin → / ; /admin/login → /login ; /admin/services/1/edit → /services/1/edit
     */
    public static function publicAdminPathToCmsPath(string $pathInfo): string
    {
        $path = '/'.ltrim($pathInfo, '/');
        if ($path === '/admin' || $path === '/admin/') {
            return '/';
        }

        if (str_starts_with($path, '/admin/')) {
            $rest = substr($path, strlen('/admin'));

            return $rest === '' ? '/' : $rest;
        }

        return $path;
    }
}
