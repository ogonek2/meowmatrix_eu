<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

final class Market
{
    public const EU = 'eu';

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return (array) config('meowmatrix.markets', []);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function definition(string $code): ?array
    {
        $markets = self::all();

        return $markets[$code] ?? null;
    }

    public static function code(?Request $request = null): string
    {
        $request ??= request();
        $host = strtolower($request->getHost());

        foreach (self::all() as $code => $market) {
            $marketHost = strtolower((string) ($market['host'] ?? ''));
            if ($marketHost !== '' && Host::hostMatches($host, $marketHost)) {
                return $code;
            }
            $www = 'www.'.$marketHost;
            if ($marketHost !== '' && Host::hostMatches($host, $www)) {
                return $code;
            }
        }

        return self::EU;
    }

    /**
     * @return array<string, mixed>
     */
    public static function current(?Request $request = null): array
    {
        $code = self::code($request);

        return self::definition($code) ?? self::definition(self::EU) ?? [
            'code' => self::EU,
            'host' => Host::siteHost(),
            'label' => 'Europe',
            'hreflang' => 'en',
            'currency' => 'EUR',
        ];
    }

    public static function isCountry(?Request $request = null): bool
    {
        return self::code($request) !== self::EU;
    }

    public static function hostFor(string $code): string
    {
        $def = self::definition($code);

        return strtolower((string) ($def['host'] ?? ''));
    }

    public static function urlFor(string $code, string $path = '/'): string
    {
        $host = self::hostFor($code);
        $path = '/'.ltrim($path, '/');

        if ($host === '') {
            $base = rtrim((string) config('meowmatrix.site_url', config('app.url')), '/');

            return $path === '/' ? $base.'/' : $base.$path;
        }

        $scheme = 'https';
        $port = '';
        if (app()->environment('local', 'testing')) {
            // Prefer https for absolute SEO URLs in tests when force_https is on
            $scheme = config('meowmatrix.force_https') ? 'https' : (request()?->getScheme() ?: 'http');
            $reqPort = request()?->getPort();
            if ($reqPort && ! in_array((int) $reqPort, [80, 443], true)) {
                $port = ':'.$reqPort;
            }
        } elseif (! config('meowmatrix.force_https')) {
            $scheme = request()?->getScheme() ?: 'https';
        }

        return $path === '/' ? $scheme.'://'.$host.$port.'/' : $scheme.'://'.$host.$port.$path;
    }

    /**
     * Absolute URL for the current market host + path.
     */
    public static function url(string $path = '/', ?Request $request = null): string
    {
        return self::urlFor(self::code($request), $path);
    }

    /**
     * @return list<string>
     */
    public static function publicHosts(): array
    {
        $hosts = [];
        foreach (self::all() as $market) {
            $host = strtolower((string) ($market['host'] ?? ''));
            if ($host !== '') {
                $hosts[] = $host;
                $hosts[] = 'www.'.$host;
            }
        }

        return array_values(array_unique($hosts));
    }

    public static function isPublicHost(string $host): bool
    {
        $host = strtolower($host);
        foreach (self::publicHosts() as $allowed) {
            if (Host::hostMatches($host, $allowed)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<array{code:string,label:string,host:string,url:string,current:bool}>
     */
    public static function switcherLinks(?Request $request = null): array
    {
        $request ??= request();
        // Drop language prefix so country switch lands on the target market default locale.
        $logical = Locale::currentLogicalPath($request);
        $qs = $request->getQueryString();
        $suffix = $qs ? '?'.$qs : '';
        $current = self::code($request);
        $links = [];

        foreach (self::all() as $code => $market) {
            $defaultLocale = Locale::defaultForMarket($code);
            $path = Locale::pathFor($logical, $defaultLocale, $code);
            $links[] = [
                'code' => $code,
                'label' => (string) ($market['short_label'] ?? $market['label'] ?? strtoupper($code)),
                'host' => (string) ($market['host'] ?? ''),
                'url' => self::urlFor($code, $path).$suffix,
                'current' => $code === $current,
            ];
        }

        return $links;
    }

    /**
     * Market-scoped query: null markets = all hosts; otherwise must include current code or "eu".
     *
     * @param  \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @return \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>
     */
    public static function scopeForCurrentMarket($query, ?Request $request = null)
    {
        $code = self::code($request);

        return $query->where(function ($q) use ($code) {
            $q->whereNull('markets')
                ->orWhereJsonContains('markets', $code)
                ->orWhereJsonContains('markets', self::EU);
        });
    }

    public static function copy(string $key, ?string $default = null, ?Request $request = null): ?string
    {
        $request ??= request();
        $code = self::code($request);
        $locale = Locale::code($request);

        $line = trans('markets.'.$code.'.'.$key, [], $locale);
        if (is_string($line) && $line !== '' && $line !== 'markets.'.$code.'.'.$key) {
            return $line;
        }

        $market = self::current($request);
        $value = Arr::get($market, 'copy.'.$key);

        return is_string($value) && $value !== '' ? $value : $default;
    }
}
