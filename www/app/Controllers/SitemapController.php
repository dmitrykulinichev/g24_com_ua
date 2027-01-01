<?php

namespace App\Controllers;

use App\Seo\SitemapBuilder;
use App\Seo\SitemapFiles;
use App\Services\TelegramService;

/**
 * HTTP карти сайту: віддати файл, перебудувати за ключем. Вміст — App\Seo\SitemapBuilder, запис файлів —
 * App\Seo\SitemapFiles (його ж кличе синхронізація блогу, щоб карта не чекала ночі).
 */
class SitemapController
{
    protected $sitemapPath;
    protected $telegram;

    public function __construct()
    {
        $this->sitemapPath = dirname(__DIR__, 2) . '/sitemap.xml';
        $this->telegram = new TelegramService();
    }

    /** САЙТ РОЗДІЛУ (app/SectionSite): окрема мапа домену розділу — для своєї властивості в Google Search Console */
    private function sectionSitemapPath(\App\SectionSite\SectionSite $site): string
    {
        return dirname(__DIR__, 2) . '/' . $site->sitemapFile;
    }

    public function index()
    {
        // Якщо статичний файл існує — Apache/Nginx роздасть його напряму (через !-f у .htaccess)
        // Цей метод є fallback на випадок, якщо статичного файлу ще немає
        if (file_exists($this->sitemapPath)) {
            header('Content-Type: application/xml; charset=UTF-8');
            readfile($this->sitemapPath);
            return;
        }

        // Генеруємо та повертаємо без збереження
        header('Content-Type: application/xml; charset=UTF-8');
        echo (new SitemapBuilder())->build();
    }

    /** /sitemap-driver.xml, /sitemap-help.xml — так само (статичний файл; цей метод — коли файлу ще немає). */
    public function driver()
    {
        $this->section(\App\SectionSite\SectionSites::driver());
    }

    public function help()
    {
        $this->section(\App\SectionSite\SectionSites::help());
    }

    private function section(\App\SectionSite\SectionSite $site): void
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $path = $this->sectionSitemapPath($site);
        if (file_exists($path)) {
            readfile($path);
            return;
        }
        echo (new SitemapBuilder())->build($site->name);
    }

    /**
     * POST/GET /api/sitemap/generate?key=...
     * Генерує та зберігає sitemap.xml як статичний файл
     */
    public function generate()
    {
        $expectedKey = $_ENV['SITEMAP_KEY'] ?? null;

        if (!$expectedKey || !hash_equals($expectedKey, $_GET['key'] ?? '')) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Forbidden']);
            return;
        }

        $result = (new SitemapFiles())->write();
        $urlsCount = $result['urls']['main'];
        $sections = array_diff_key($result['urls'], ['main' => 0]);
        $written = $result['written'];
        $counts = implode('; ', array_map(fn ($name, $n) => "sitemap-{$name}.xml: {$n}", array_keys($sections), $sections));
        if (!$written) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Failed to write sitemap.xml']);
            $this->telegram->sendMessage(
                "🔴 <b>Генерація карти сайту — помилка</b>\nНе вдалось записати sitemap.xml ({$urlsCount} URL) чи мапи розділів ({$counts})."
            );
            return;
        }

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'urls'    => $urlsCount,
            'saved'   => $this->sitemapPath,
        ] + array_combine(array_map(fn ($name) => "{$name}_urls", array_keys($sections)), $sections));

        // Не змушуємо клієнта чекати ще й на Telegram (до 5с) — завершуємо
        // відповідь тут, якщо середовище дозволяє (PHP-FPM).
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }

        $this->telegram->sendMessage(
            "🟢 <b>Карта сайту згенерована</b>\nURL у файлі: {$urlsCount}; {$counts}"
        );
    }
}
