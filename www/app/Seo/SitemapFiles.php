<?php

namespace App\Seo;

use App\SectionSite\SectionSites;

/**
 * Запис карт сайту у файли, які веб-сервер віддає напряму: sitemap.xml і по одній на сайт розділу.
 * Кличуть нічний крон (SitemapController::generate) і синхронізація блогу — тому замок: дві збірки одночасно
 * перезаписали б одна одній дати (ContentDates). Файл міняється цілком, Google не прочитає половину карти.
 */
final class SitemapFiles
{
    public function __construct(private ?string $root = null)
    {
        $this->root ??= dirname(__DIR__, 2);
    }

    /** @return array{written: bool, urls: array<string, int>} кількість адрес: main і кожен сайт розділу */
    public function write(): array
    {
        $lock = fopen(sys_get_temp_dir() . '/g24_sitemap.lock', 'c');
        $lock && flock($lock, LOCK_EX);
        try {
            $files = ['main' => 'sitemap.xml'];
            foreach (SectionSites::all() as $site) {
                $files[$site->name] = $site->sitemapFile;
            }
            $builder = new SitemapBuilder();
            $written = true;
            $urls = [];
            foreach ($files as $name => $file) {
                $xml = $builder->build($name);
                $urls[$name] = substr_count($xml, '<url>');
                $written = AtomicFile::put("{$this->root}/{$file}", $xml) && $written;
            }

            return ['written' => $written, 'urls' => $urls];
        } finally {
            if ($lock) {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
        }
    }
}
