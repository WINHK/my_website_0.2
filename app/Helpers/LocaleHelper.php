<?php

namespace App\Helpers;

class LocaleHelper
{
    /**
     * Get the current locale
     */
    public static function current(): string
    {
        return app()->getLocale();
    }

    /**
     * Check if current locale is Chinese (Hong Kong)
     */
    public static function isChineseHK(): bool
    {
        return app()->getLocale() === 'zh-HK';
    }

    /**
     * Check if current locale is English
     */
    public static function isEnglish(): bool
    {
        return app()->getLocale() === 'en';
    }

    /**
     * Get all supported locales
     */
    public static function supported(): array
    {
        return config('app.supported_locales', ['en']);
    }

    /**
     * Get locale display name
     */
    public static function displayName(?string $locale = null): string
    {
        $locale = $locale ?? self::current();

        return match ($locale) {
            'en' => 'English',
            'zh-HK' => 'Chinese (Hong Kong)',
            default => $locale,
        };
    }

    /**
     * Get locale native name
     */
    public static function nativeName(?string $locale = null): string
    {
        $locale = $locale ?? self::current();

        return match ($locale) {
            'en' => 'English',
            'zh-HK' => '中文（香港）',
            default => $locale,
        };
    }

    /**
     * Get locale short code
     */
    public static function shortCode(?string $locale = null): string
    {
        $locale = $locale ?? self::current();
        return substr($locale, 0, 2);
    }

    /**
     * Get language URL for the given locale
     */
    public static function url(?string $locale = null): string
    {
        $locale = $locale ?? self::current();
        return request()->fullUrlWithQuery(['lang' => $locale]);
    }
}
