<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Public-site locales (content language), distinct from Market (country host).
 *
 * URL rule: the market's default locale has no path prefix (preserves existing
 * URLs). Other locales use /{locale}/... on the same host.
 */
final class Locale
{
    public const EN = 'en';

    public const PL = 'pl';

    public const NL = 'nl';

    public const SV = 'sv';

    /**
     * @return list<string>
     */
    public static function codes(): array
    {
        return [self::EN, self::PL, self::NL, self::SV];
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::EN => 'English',
            self::PL => 'Polski',
            self::NL => 'Nederlands',
            self::SV => 'Svenska',
        ];
    }

    public static function label(?string $code = null): string
    {
        $code ??= self::code();

        return self::labels()[$code] ?? strtoupper((string) $code);
    }

    public static function isValid(?string $code): bool
    {
        return is_string($code) && in_array($code, self::codes(), true);
    }

    /**
     * Default content locale for a market host code (eu/pl/nl/ie/se).
     */
    public static function defaultForMarket(?string $marketCode = null): string
    {
        $marketCode ??= Market::code();
        $configured = config('meowmatrix.markets.'.$marketCode.'.default_locale');

        if (self::isValid(is_string($configured) ? $configured : null)) {
            return $configured;
        }

        return match ($marketCode) {
            'pl' => self::PL,
            'nl' => self::NL,
            'se' => self::SV,
            default => self::EN,
        };
    }

    public static function code(?Request $request = null): string
    {
        $request ??= request();

        $fromRequest = $request->attributes->get('mm_locale');
        if (self::isValid(is_string($fromRequest) ? $fromRequest : null)) {
            return $fromRequest;
        }

        $app = app()->getLocale();
        if (self::isValid($app)) {
            return $app;
        }

        return self::defaultForMarket();
    }

    public static function set(string $locale, ?Request $request = null): void
    {
        if (! self::isValid($locale)) {
            return;
        }

        $request ??= request();
        $request->attributes->set('mm_locale', $locale);
        app()->setLocale($locale);
    }

    /**
     * Strip a leading /{locale} segment when it is a known locale code.
     *
     * @return array{0: string|null, 1: string} [localeOrNull, pathWithoutLocale]
     */
    public static function stripPrefix(string $path): array
    {
        $path = '/'.ltrim($path, '/');
        if ($path === '/') {
            return [null, '/'];
        }

        $segments = explode('/', trim($path, '/'));
        $first = $segments[0] ?? '';
        if (! self::isValid($first)) {
            return [null, $path === '' ? '/' : $path];
        }

        array_shift($segments);
        $rest = $segments === [] ? '/' : '/'.implode('/', $segments);

        return [$first, $rest];
    }

    /**
     * Prefixed path for a locale on the current (or given) market.
     * Default market locale → unprefixed path.
     */
    public static function pathFor(string $logicalPath, ?string $locale = null, ?string $marketCode = null): string
    {
        $logicalPath = '/'.ltrim($logicalPath, '/');
        if ($logicalPath === '//') {
            $logicalPath = '/';
        }

        [$maybeLocale, $stripped] = self::stripPrefix($logicalPath);
        if ($maybeLocale !== null) {
            $logicalPath = $stripped;
        }

        // Static assets are never locale-prefixed
        $trimmed = ltrim($logicalPath, '/');
        if (str_starts_with($trimmed, 'images/')
            || str_starts_with($trimmed, 'storage/')
            || str_starts_with($trimmed, 'build/')
            || str_starts_with($trimmed, 'fonts/')
            || str_starts_with($trimmed, 'vendor/')) {
            return $logicalPath === '/' ? '/' : $logicalPath;
        }

        $locale ??= self::code();
        $default = self::defaultForMarket($marketCode);

        if ($locale === $default) {
            return $logicalPath === '/' ? '/' : $logicalPath;
        }

        if ($logicalPath === '/') {
            return '/'.$locale;
        }

        return '/'.$locale.$logicalPath;
    }

    /**
     * Absolute URL for a logical path in a locale on a market host.
     */
    public static function urlFor(string $logicalPath, ?string $locale = null, ?string $marketCode = null): string
    {
        $marketCode ??= Market::code();
        $locale ??= self::code();
        $path = self::pathFor($logicalPath, $locale, $marketCode);

        return Market::urlFor($marketCode, $path);
    }

    /**
     * Logical path of the current request (locale prefix removed).
     */
    public static function currentLogicalPath(?Request $request = null): string
    {
        $request ??= request();
        $path = $request->getPathInfo() ?: '/';
        [, $logical] = self::stripPrefix($path);

        return $logical;
    }

    /**
     * Language switcher links on the current market host.
     *
     * @return list<array{code:string,label:string,url:string,current:bool}>
     */
    public static function switcherLinks(?Request $request = null): array
    {
        $request ??= request();
        $logical = self::currentLogicalPath($request);
        $qs = $request->getQueryString();
        $suffix = $qs ? '?'.$qs : '';
        $current = self::code($request);
        $market = Market::code($request);
        $links = [];

        foreach (self::codes() as $code) {
            $links[] = [
                'code' => $code,
                'label' => self::label($code),
                'url' => self::urlFor($logical, $code, $market).$suffix,
                'current' => $code === $current,
            ];
        }

        return $links;
    }

    /**
     * Market host that owns a content locale for SEO (canonical + hreflang + sitemap).
     *
     * One primary host per language avoids five URLs claiming hreflang="pl".
     * English: Ireland keeps en-IE on ie.*; everywhere else prefers the EU host.
     */
    public static function preferredMarketForLocale(string $locale, ?string $currentMarket = null): string
    {
        return match ($locale) {
            self::PL => 'pl',
            self::NL => 'nl',
            self::SV => 'se',
            self::EN => ($currentMarket === 'ie') ? 'ie' : 'eu',
            default => 'eu',
        };
    }

    public static function isCanonicalMarketForLocale(string $locale, ?string $market = null): bool
    {
        $market ??= Market::code();

        return self::preferredMarketForLocale($locale, $market) === $market;
    }

    /**
     * Absolute canonical URL for a logical path in the active (or given) locale.
     * Points at the preferred market host for that locale, not necessarily the
     * host the visitor is currently on.
     */
    public static function canonicalUrl(string $logicalPath, ?string $locale = null, ?string $currentMarket = null): string
    {
        $locale ??= self::code();
        $currentMarket ??= Market::code();
        $query = '';
        if (str_contains($logicalPath, '?')) {
            [$logicalPath, $qs] = explode('?', $logicalPath, 2);
            $query = '?'.$qs;
        }

        $market = self::preferredMarketForLocale($locale, $currentMarket);

        return self::urlFor($logicalPath, $locale, $market).$query;
    }

    /**
     * Reciprocal hreflang set: exactly one URL per language / regional code.
     *
     * @return list<array{hreflang: string, url: string}>
     */
    public static function alternateLinks(string $logicalPath): array
    {
        $query = '';
        if (str_contains($logicalPath, '?')) {
            [$logicalPath, $qs] = explode('?', $logicalPath, 2);
            $query = '?'.$qs;
        }

        $links = [
            ['hreflang' => 'en', 'url' => self::urlFor($logicalPath, self::EN, 'eu').$query],
            ['hreflang' => 'en-IE', 'url' => self::urlFor($logicalPath, self::EN, 'ie').$query],
            ['hreflang' => 'pl', 'url' => self::urlFor($logicalPath, self::PL, 'pl').$query],
            ['hreflang' => 'nl', 'url' => self::urlFor($logicalPath, self::NL, 'nl').$query],
            ['hreflang' => 'sv', 'url' => self::urlFor($logicalPath, self::SV, 'se').$query],
            ['hreflang' => 'x-default', 'url' => self::urlFor($logicalPath, self::EN, 'eu').$query],
        ];

        $uk = config('meowmatrix.hreflang.uk');
        if (is_string($uk) && $uk !== '') {
            $links[] = [
                'hreflang' => 'uk',
                'url' => rtrim($uk, '/').'/',
            ];
        }

        return $links;
    }

    /**
     * BCP47 / hreflang value for a market + content locale pair.
     *
     * Prefer alternateLinks() for page head tags. This helper remains for
     * callers that need a single code for a preferred market/locale pair.
     */
    public static function hreflang(string $marketCode, string $locale): string
    {
        // Language-only codes for pl/nl/sv. Never emit invalid pairs such as pl-GB.
        // English: EU = en, Ireland = en-IE. Non-preferred English hosts are not
        // emitted as separate hreflang entries (they canonicalise to EU).
        return match (true) {
            $locale === self::EN && $marketCode === 'ie' => 'en-IE',
            $locale === self::EN => 'en',
            $locale === self::PL => 'pl',
            $locale === self::NL => 'nl',
            $locale === self::SV => 'sv',
            default => $locale,
        };
    }

    /**
     * Resolve a named site route for the active (or given) locale.
     *
     * @param  mixed  $parameters
     */
    public static function route(string $name, mixed $parameters = [], bool $absolute = true, ?string $locale = null): string
    {
        $locale ??= self::code();
        $default = self::defaultForMarket();

        if ($locale === $default) {
            return route($name, $parameters, $absolute);
        }

        $prefixed = $locale.'.'.$name;
        if (Route::has($prefixed)) {
            return route($prefixed, $parameters, $absolute);
        }

        // Fallback: build from unprefixed route then rewrite path
        $url = route($name, $parameters, $absolute);
        $parts = parse_url($url);
        $path = $parts['path'] ?? '/';
        $rebuilt = self::pathFor($path, $locale);
        $base = ($parts['scheme'] ?? 'https').'://'.($parts['host'] ?? '').(isset($parts['port']) ? ':'.$parts['port'] : '');

        return $base.$rebuilt.(isset($parts['query']) ? '?'.$parts['query'] : '').(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }

    /**
     * Register public site routes once without prefix and once per locale prefix.
     */
    public static function registerPublicRoutes(): void
    {
        $file = base_path('routes/site.php');

        require $file;

        foreach (self::codes() as $locale) {
            Route::prefix($locale)
                ->as($locale.'.')
                ->group($file);
        }
    }
}
