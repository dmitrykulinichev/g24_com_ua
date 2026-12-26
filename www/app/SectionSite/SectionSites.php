<?php

namespace App\SectionSite;

/**
 * Розділи лендінгу на своїх доменах (README.md поруч). Спільний код сайту питає current() — який розділ обслуговує
 * цей запит (null — основний сайт g24.com.ua).
 */
final class SectionSites
{
    private static ?array $all = null;

    /** Посібник водія — driver.g24.com.ua: без посилань на SaaS-сайт. */
    public static function driver(): SectionSite
    {
        return self::all()['driver'];
    }

    /** Посібник персоналу — help.g24.com.ua: з посиланнями на основний сайт (ліди). */
    public static function help(): SectionSite
    {
        return self::all()['help'];
    }

    /** @return array<string, SectionSite> */
    public static function all(): array
    {
        return self::$all ??= [
            'driver' => new SectionSite('driver', '/driver', 'DRIVER_HOST', 'driver.g24.com.ua', 'sitemap-driver.xml', leads: false),
            'help' => new SectionSite('help', '/help', 'HELP_HOST', 'help.g24.com.ua', 'sitemap-help.xml', leads: true),
        ];
    }

    /** Розділ, на домен якого прийшов запит; null — основний сайт. */
    public static function current(?string $requestHost = null): ?SectionSite
    {
        foreach (self::all() as $site) {
            if ($site->active($requestHost)) {
                return $site;
            }
        }

        return null;
    }

    /** Вхідна точка (index.php): домен розділу — адреса всередину розділу; основний домен — 301 зі старих адрес розділів. */
    public static function handleRequest(): void
    {
        $current = self::current();
        if ($current) {
            $current->handleRequest();

            return;
        }
        foreach (self::all() as $site) {
            $site->handleRequest();  // на основному домені: 301, якщо адреса цього розділу (і exit)
        }
    }

    /** Розділ, до якого належить адреса основного сайту (для мап сайту); null — ні до якого. */
    public static function forUrl(string $url): ?SectionSite
    {
        foreach (self::all() as $site) {
            if ($site->isSectionUrl($url)) {
                return $site;
            }
        }

        return null;
    }
}
