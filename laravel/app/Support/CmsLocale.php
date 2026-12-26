<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;

class CmsLocale
{
    public const SESSION_KEY = 'cms_locale';

    /**
     * @return list<string>
     */
    public static function codes(): array
    {
        return ['en', 'pl', 'nl', 'sv'];
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            'en' => 'English',
            'pl' => 'Polski',
            'nl' => 'Nederlands',
            'sv' => 'Svenska',
        ];
    }

    public static function label(?string $locale = null): string
    {
        $locale = $locale ?? self::get();

        return self::labels()[$locale] ?? strtoupper($locale);
    }

    public static function get(): string
    {
        $locale = Session::get(self::SESSION_KEY, 'en');

        return in_array($locale, self::codes(), true) ? $locale : 'en';
    }

    public static function set(string $locale): void
    {
        if (! in_array($locale, self::codes(), true)) {
            return;
        }

        Session::put(self::SESSION_KEY, $locale);
    }

    public static function isBase(?string $locale = null): bool
    {
        return ($locale ?? self::get()) === 'en';
    }

    public static function isValid(string $locale): bool
    {
        return in_array($locale, self::codes(), true);
    }

    public static function display(Model $model, string $attribute): mixed
    {
        return $model->translated($attribute, self::get());
    }
}