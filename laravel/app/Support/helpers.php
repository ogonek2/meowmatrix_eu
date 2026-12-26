<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('media_public_url')) {
    function media_public_url(?string $path): ?string
    {
        if (! is_string($path) || $path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        // Committed public assets (e.g. /images/demos/*.jpg) live under public/
        $trimmed = ltrim($path, '/');
        if (Str::startsWith($trimmed, ['images/', 'fonts/', 'build/'])) {
            return '/'.$trimmed;
        }

        // Root-relative so images work regardless of APP_URL host/port
        // (absolute Storage::url() can point at http://localhost while the
        // site is served from 127.0.0.1:8000, which blanks team photos).
        $relative = Storage::disk('public')->url($trimmed);
        if (Str::startsWith($relative, ['http://', 'https://'])) {
            $parts = parse_url($relative);
            $relative = ($parts['path'] ?? '/').(isset($parts['query']) ? '?'.$parts['query'] : '');
        }

        return $relative;
    }
}

if (! function_exists('site_url')) {
    function site_url(string $path = '/'): string
    {
        // On public market hosts, build absolute URLs for the current country/EU host.
        // Never call Market while resolving a CMS request (would mis-detect / recurse).
        if (app()->bound('request') && request() !== null) {
            $host = strtolower((string) request()->getHost());
            if ($host !== ''
                && ! \App\Support\Host::isCmsRequest()
                && \App\Support\Market::isPublicHost($host)) {
                $market = \App\Support\Market::code();
                $localized = \App\Support\Locale::pathFor($path, \App\Support\Locale::code(), $market);

                return \App\Support\Market::urlFor($market, $localized);
            }
        }

        $base = rtrim((string) config('meowmatrix.site_url', config('app.url')), '/');
        $path = '/'.ltrim($path, '/');

        return $path === '/' ? $base.'/' : $base.$path;
    }
}

if (! function_exists('market_url')) {
    function market_url(string $code, string $path = '/', ?string $locale = null): string
    {
        $locale ??= \App\Support\Locale::defaultForMarket($code);
        $localized = \App\Support\Locale::pathFor($path, $locale, $code);

        return \App\Support\Market::urlFor($code, $localized);
    }
}

if (! function_exists('locale_route')) {
    /**
     * @param  mixed  $parameters
     */
    function locale_route(string $name, mixed $parameters = [], bool $absolute = true, ?string $locale = null): string
    {
        return \App\Support\Locale::route($name, $parameters, $absolute, $locale);
    }
}

if (! function_exists('locale_url')) {
    function locale_url(string $path = '/', ?string $locale = null, ?string $market = null): string
    {
        return \App\Support\Locale::urlFor($path, $locale, $market);
    }
}

if (! function_exists('cms_url')) {
    function cms_url(string $path = '/'): string
    {
        return \App\Support\Host::cmsUrl($path);
    }
}

if (! function_exists('contact_email')) {
    /**
     * Public company contact email. Prefers the EU CMS site_settings row
     * (key contact_email) so live can update without reseeding; falls back to
     * CONTACT_EMAIL / config. Does not affect CMS admin login users.email.
     */
    function contact_email(): string
    {
        $fromDb = \App\Models\SiteSetting::getValue('contact_email');
        if (is_array($fromDb)) {
            $nested = $fromDb['value'] ?? null;
            if (is_string($nested) && filter_var($nested, FILTER_VALIDATE_EMAIL)) {
                return $nested;
            }
        }
        if (is_string($fromDb) && filter_var($fromDb, FILTER_VALIDATE_EMAIL)) {
            return $fromDb;
        }

        return (string) config('meowmatrix.contact_email', 'office@honbadger.com');
    }
}

if (! function_exists('contains_cyrillic')) {
    function contains_cyrillic(?string $value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }

        return (bool) preg_match('/[\x{0400}-\x{04FF}]/u', $value);
    }
}

if (! function_exists('team_safe_accent')) {
    /**
     * Map CMS accent colors onto the approved ZZZ asphalt palette
     * (gray / black / white / yellow, minimal red, a little purple).
     * Never returns near-black accents that disappear on dark cards.
     */
    function team_safe_accent(?string $color): string
    {
        $fallback = '#f5c518';
        if (! is_string($color) || ! preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color)) {
            return $fallback;
        }

        $hex = ltrim($color, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $hex = strtolower($hex);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $luma = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;

        // Near-black / too dark for role text + badge on asphalt cards
        if ($luma < 0.28 || $max < 48) {
            return $fallback;
        }

        // Already yellow / gold
        if ($r > 180 && $g > 150 && $b < 120) {
            return '#'.$hex;
        }

        // Soft / light purple (allowed sparingly)
        if ($b > $r && $b > $g && $r > 120 && $luma > 0.45) {
            return '#bba9e9';
        }

        // Pink / magenta → yellow (palette-first; purple reserved for soft lilac)
        if ($r > 160 && $b > 100 && $g < 120) {
            return $fallback;
        }

        // Blue / cyan → yellow (blue is outside palette)
        if ($b > $r + 20 && $b > $g) {
            return $fallback;
        }

        // Red / rose → minimal approved red (only when clearly red-dominant)
        if ($r > 170 && $r > $g + 40 && $r > $b + 40) {
            return '#e11d48';
        }

        // Neutrals: light gray / white
        if ($max - $min < 28) {
            if ($luma > 0.82) {
                return '#f4f4f5';
            }
            if ($luma > 0.45) {
                return '#a1a1aa';
            }

            return $fallback;
        }

        return $fallback;
    }
}

if (! function_exists('team_accent_ink')) {
    /** Ink color for text sitting on a team accent badge/chip. */
    function team_accent_ink(string $accent): string
    {
        $hex = ltrim($accent, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        $luma = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;

        return $luma > 0.55 ? '#0a0a0b' : '#ffffff';
    }
}
