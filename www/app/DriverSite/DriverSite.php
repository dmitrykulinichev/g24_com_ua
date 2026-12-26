<?php

namespace App\DriverSite;

use App\SectionSite\SectionSite;
use App\SectionSite\SectionSites;

/**
 * САЙТ ВОДІЯ — посібник водія на driver.g24.com.ua (README.md поруч). Логіка — спільна для всіх розділів на своїх
 * доменах: App\SectionSite\SectionSite (розділ «driver» у SectionSites). Цей клас — коротке ім'я для коду й тестів,
 * що працюють саме з сайтом водія.
 */
final class DriverSite
{
    public const SITEMAP_FILE = 'sitemap-driver.xml';

    private static function site(): SectionSite
    {
        return SectionSites::driver();
    }

    public static function handleRequest(): void { self::site()->handleRequest(); }
    public static function link(string $path, string $localePrefix): string { return self::site()->link($path, $localePrefix); }
    public static function mainUrl(): string { return self::site()->mainUrl(); }
    public static function host(): string { return self::site()->host(); }
    public static function url(): string { return self::site()->url(); }
    public static function mainHosts(): array { return self::site()->mainHosts(); }
    public static function active(?string $requestHost = null): bool { return self::site()->active($requestHost); }
    public static function internalUri(string $uri): string { return self::site()->internalUri($uri); }
    public static function publicPath(string $path): string { return self::site()->publicPath($path); }
    public static function rewriteLinks(string $html): string { return self::site()->rewriteLinks($html); }
    public static function redirectFromMain(string $uri, ?string $requestHost = null): ?string { return self::site()->redirectFromMain($uri, $requestHost); }
    public static function isSectionUrl(string $url): bool { return self::site()->isSectionUrl($url); }
    public static function sitemapUrl(string $url): string { return self::site()->sitemapUrl($url); }
    public static function driverUrl(string $uri): ?string { return self::site()->sectionUrl($uri); }
}
