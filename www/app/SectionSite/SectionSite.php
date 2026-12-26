<?php

namespace App\SectionSite;

use App\I18n\Locale;

/**
 * САЙТ РОЗДІЛУ — розділ лендінгу на своєму домені (README.md поруч): посібник водія `driver.g24.com.ua` (/driver) і
 * посібник персоналу `help.g24.com.ua` (/help). Та сама тека сайту (на хостингу — символьне посилання на www), сайт
 * обирається за доменом запиту. Перелік розділів — SectionSites; спільний код питає SectionSites::current().
 *
 * На домені розділу: адреси без префікса розділу («/start»), всередині — звичайні адреси розділу («/driver/start»),
 * будь-яка інша сторінка сайту — 404 розділу. На основному домені: префікс розділу назавжди (301) переїхав на його домен.
 * Локально (localhost) нічого не змінюється, доки запит не прийде з доменом розділу.
 */
final class SectionSite
{
    /**
     * @param string $name        «driver», «help» — для шаблонів (views/{name}-site) і мап
     * @param string $section     префікс розділу на основному сайті («/driver»)
     * @param string $hostEnv     змінна .env з доменом («DRIVER_HOST»)
     * @param string $defaultHost домен за замовчуванням
     * @param string $sitemapFile мапа сайту домену розділу (статичний файл поруч із sitemap.xml)
     * @param bool   $leads       чи шапка й підвал ведуть на основний сайт (заявка, ціни): посібник персоналу — так,
     *                            водія — ні (водієві SaaS-сайт не показуємо)
     */
    public function __construct(
        public readonly string $name,
        public readonly string $section,
        private readonly string $hostEnv,
        private readonly string $defaultHost,
        public readonly string $sitemapFile,
        public readonly bool $leads,
    ) {}

    /** Що відкривається напряму, без розділу: файли, API розділу, мапа сайту. */
    private function passthrough(): array
    {
        return ['/assets/', '/api' . $this->section . '/', '/favicon', '/robots.txt', '/' . $this->sitemapFile];
    }

    /**
     * Вхідна точка (index.php, до мов і маршрутів). Домен водія: адресу запиту перекладено в адресу розділу
     * («/start» → «/driver/start»). Основний домен: `/driver…` → 301 на домен розділу (запит на цьому закінчено).
     */
    public function handleRequest(): void
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        if ($this->active()) {
            $_SERVER['REQUEST_URI'] = $this->internalUri($uri);

            return;
        }
        $redirect = $this->redirectFromMain($uri);
        if ($redirect !== null) {
            header('Location: ' . $redirect, true, 301);
            exit;
        }
    }

    /**
     * Посилання для сторінки на домені розділу (LocalizedUrl::to): сторінка розділу — відносна адреса без `/driver`
     * («/en/shift»); будь-яка інша сторінка сайту (політика, умови) — повна адреса основного домену.
     * [$path] — шлях без мови, [$localePrefix] — «» чи «/en».
     */
    public function link(string $path, string $localePrefix): string
    {
        if ($this->isSectionPath($path)) {
            $public = $this->publicPath($path);

            return $localePrefix === '' ? $public : ($public === '/' ? $localePrefix : $localePrefix . $public);
        }

        return $this->mainUrl() . ($localePrefix === '' ? $path : ($path === '/' ? $localePrefix : $localePrefix . $path));
    }

    /** Основний сайт (APP_URL) — для посилань із сайту водія на політику, умови тощо. */
    public function mainUrl(): string
    {
        return rtrim($_ENV['APP_URL'] ?? 'https://g24.com.ua', '/');
    }

    public function host(): string
    {
        return strtolower($_ENV[$this->hostEnv] ?? $this->defaultHost);
    }

    public function url(): string
    {
        return 'https://' . $this->host();
    }

    /** Свій потік Google Analytics розділу (GOOGLE_ANALYTICS_ID_<NAME>) — сайт розділу аналізуємо окремо від основного. */
    public function analyticsId(): ?string
    {
        return ($_ENV['GOOGLE_ANALYTICS_ID_' . strtoupper($this->name)] ?? '') ?: null;
    }

    /** Основні домени, з яких `/driver…` переадресовується (з APP_URL; www. — теж). */
    public function mainHosts(): array
    {
        $host = strtolower(parse_url($_ENV['APP_URL'] ?? '', PHP_URL_HOST) ?: '');

        return $host === '' ? [] : array_values(array_unique([$host, 'www.' . preg_replace('/^www\./', '', $host)]));
    }

    /** Запит прийшов на домен розділу. */
    public function active(?string $requestHost = null): bool
    {
        return self::normalizeHost($requestHost ?? ($_SERVER['HTTP_HOST'] ?? '')) === $this->host();
    }

    /** Адреса домену розділу → адреса розділу: «/en/start?x» → «/en/driver/start?x», «/» → «/driver». */
    public function internalUri(string $uri): string
    {
        [$path, $query] = self::split($uri);
        foreach ($this->passthrough() as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return $uri;
            }
        }
        [$localePrefix, $rest] = self::splitLocale($path);
        if ($rest === $this->section || str_starts_with($rest, $this->section . '/')) {
            $rest = substr($rest, strlen($this->section)) ?: '/';  // «/driver/start» на домені розділу — те саме, що «/start»
        }

        return $localePrefix . $this->section . ($rest === '/' ? '' : $rest) . $query;
    }

    /** Шлях розділу для посилань на домені розділу: «/driver/start» → «/start», «/driver» → «/»; інше — без змін. */
    public function publicPath(string $path): string
    {
        if ($path === $this->section) {
            return '/';
        }

        return str_starts_with($path, $this->section . '/') ? substr($path, strlen($this->section)) : $path;
    }

    /** Посилання на розділ у готовому HTML (тексти сторінок пишуть «/driver/shift», «/en/driver/shift»). */
    public function rewriteLinks(string $html): string
    {
        return preg_replace_callback(
            '#href="((?:/[a-z]{2})?)' . preg_quote($this->section, '#') . '(/[^"]*)?"#',
            fn ($m) => 'href="' . (($m[1] . ($m[2] ?? '')) ?: '/') . '"',
            $html,
        );
    }

    /**
     * Куди переадресувати запит основного домену: `/driver…` → домен розділу; null — не переадресовувати.
     */
    public function redirectFromMain(string $uri, ?string $requestHost = null): ?string
    {
        if (!in_array(self::normalizeHost($requestHost ?? ($_SERVER['HTTP_HOST'] ?? '')), $this->mainHosts(), true)) {
            return null;
        }

        return $this->sectionUrl($uri);
    }

    /**
     * Чи це сторінка розділу (абсолютна адреса основного сайту): мапи окремі — такі сторінки йдуть лише в мапу
     * домену розділу (SitemapController).
     */
    public function isSectionUrl(string $url): bool
    {
        if ($this->isSiteHostUrl($url)) {
            return true;  // мапу збирають на самому домені розділу — адреси вже його
        }

        return $this->sectionUrl(parse_url($url, PHP_URL_PATH) ?: '/') !== null;
    }

    /**
     * Адреса сторінки розділу для мапи домену розділу: «https://g24.com.ua/en/driver/shift» →
     * «https://driver.g24.com.ua/en/shift»; інша адреса — без змін.
     */
    public function sitemapUrl(string $url): string
    {
        if ($this->isSiteHostUrl($url)) {
            return $url;
        }
        $path = parse_url($url, PHP_URL_PATH) ?: '/';

        return $this->sectionUrl($path) ?? $url;
    }

    /**
     * Адреса сторінки розділу на домені розділу — для посилань з основного сайту:
     * «/en/driver/shift?x» → «https://driver.g24.com.ua/en/shift?x»; не сторінка розділу — null.
     */
    public function sectionUrl(string $uri): ?string
    {
        [$path, $query] = self::split($uri);
        [$localePrefix, $rest] = self::splitLocale($path);
        if (!$this->isSectionPath($rest)) {
            return null;
        }
        $public = $localePrefix . $this->publicPath($rest);

        return $this->url() . ($public === '/' ? '/' : rtrim($public, '/')) . $query;
    }

    private function isSiteHostUrl(string $url): bool
    {
        return self::normalizeHost((string) parse_url($url, PHP_URL_HOST)) === $this->host();
    }

    private function isSectionPath(string $path): bool
    {
        return $path === $this->section || str_starts_with($path, $this->section . '/');
    }

    private static function normalizeHost(string $host): string
    {
        return strtolower(preg_replace('/:\d+$/', '', $host));
    }

    /** @return array{0: string, 1: string} шлях і «?запит» */
    private static function split(string $uri): array
    {
        $pos = strpos($uri, '?');

        return $pos === false ? [$uri ?: '/', ''] : [substr($uri, 0, $pos) ?: '/', substr($uri, $pos)];
    }

    /** «/en/start» → ['/en', '/start']; без мовного префікса — ['', шлях]. */
    private static function splitLocale(string $path): array
    {
        if (preg_match('#^/([a-z]{2})(/.*)?$#', $path, $m)
            && $m[1] !== Locale::config()->default()
            && Locale::config()->isSupported($m[1])) {
            return ['/' . $m[1], $m[2] ?? '/'];
        }

        return ['', $path];
    }
}
