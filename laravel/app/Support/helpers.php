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

        return Storage::disk('public')->url(ltrim($path, '/'));
    }
}

if (! function_exists('site_url')) {
    function site_url(string $path = '/'): string
    {
        $base = rtrim((string) config('meowmatrix.site_url', config('app.url')), '/');
        $path = '/'.ltrim($path, '/');

        return $path === '/' ? $base.'/' : $base.$path;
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
