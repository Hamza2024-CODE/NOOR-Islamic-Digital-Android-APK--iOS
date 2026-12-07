<?php
declare(strict_types=1);

namespace Noor;

class I18n
{
    private static string $lang = 'ar';
    private static array $translations = [];

    public static function init(): void
    {
        Auth::initSession();
        $supported = ['ar', 'fr', 'en'];

        if (isset($_GET['lang']) && in_array($_GET['lang'], $supported, true)) {
            self::$lang = $_GET['lang'];
            $_SESSION['lang'] = self::$lang;
            setcookie('noor_lang', self::$lang, time() + 86400 * 365, '/');
        } elseif (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], $supported, true)) {
            self::$lang = $_SESSION['lang'];
        } elseif (!empty($_COOKIE['noor_lang']) && in_array($_COOKIE['noor_lang'], $supported, true)) {
            self::$lang = $_COOKIE['noor_lang'];
        }

        self::$translations = require __DIR__ . '/../resources/lang/' . self::$lang . '.php';
    }

    public static function lang(): string
    {
        return self::$lang;
    }

    public static function dir(): string
    {
        return self::$lang === 'ar' ? 'rtl' : 'ltr';
    }

    public static function isRtl(): bool
    {
        return self::$lang === 'ar';
    }

    public static function t(string $key, string $default = ''): string
    {
        return self::$translations[$key] ?? ($default !== '' ? $default : $key);
    }

    public static function all(): array
    {
        return self::$translations;
    }
}
