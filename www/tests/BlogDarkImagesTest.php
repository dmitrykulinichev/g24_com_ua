<?php

use App\Blog\BlogImages;
use App\Blog\BlogStore;
use App\Blog\BlogSync;
use App\I18n\Locale;
use App\I18n\LocaleConfig;
use App\I18n\LocalizedUrl;

/** Темні версії картинок у статтях блогу: ![alt](світла "dark:темна") → файл «….dark.webp» поруч і дві <img> на сторінці. */

$withSite = function (callable $test) {
    $root = sys_get_temp_dir() . '/blog-dark-' . bin2hex(random_bytes(4));
    mkdir("{$root}/content/blog", 0755, true);
    Locale::useConfig(LocaleConfig::load([
        'default' => 'uk', 'locales' => ['uk' => ['hreflang' => 'uk']], 'public' => ['uk'], 'localized_paths' => ['/'], 'preview' => false,
    ]));
    BlogStore::useRoot($root);
    LocalizedUrl::forgetContent();
    try {
        $test($root);
    } finally {
        exec('rm -rf ' . escapeshellarg($root));
        BlogStore::useRoot(null);
        LocalizedUrl::forgetContent();
        Locale::useConfig(null);
    }
};
$fetch = fn (string $url) => ['webp-' . basename($url), 'image/webp'];
$feed = fn (string $content) => [['slug' => 'day', 'title' => 'День', 'published_at' => '2026-10-01', 'content' => $content, 'translations' => []]];

return [
    'темна пара: синхронізація кладе «.dark» поруч зі світлою й прибирає позначку з тексту' => function () use ($withSite, $fetch, $feed) {
        $withSite(function (string $root) use ($fetch, $feed) {
            $report = (new BlogSync($fetch))->run($feed("![Головна](https://93.184.216.34/light \"dark:https://93.184.216.34/dark\")\n\n![Інша](https://93.184.216.34/other)"));
            same(3, $report['images_downloaded']);
            $text = file_get_contents(BlogStore::file('day', 'uk'));
            check(!str_contains($text, 'dark:'), 'позначка dark: лишилась у тексті');
            preg_match_all('#\]\((/assets/[^)]+)\)#', $text, $m);
            same(2, count($m[1]));
            $dark = preg_replace('/\.webp$/', '.dark.webp', $m[1][0]);
            check(is_file($root . $dark), "немає темної версії {$dark}");
            same('webp-dark', file_get_contents($root . $dark));
            check(!is_file($root . preg_replace('/\.webp$/', '.dark.webp', $m[1][1])), 'у картинки без пари з\'явилась темна');
            // Повторна синхронізація не видаляє темну як «застарілу»
            (new BlogSync($fetch))->run($feed("![Головна](https://93.184.216.34/light \"dark:https://93.184.216.34/dark\")"));
            check(is_file($root . $dark), 'темна зникла після повторної синхронізації');
            // Нова адреса темної (перезняли) — завантажується заново, світла лишається та сама
            $again = (new BlogSync($fetch))->run($feed("![Головна](https://93.184.216.34/light \"dark:https://93.184.216.34/dark2\")"));
            same(1, $again['images_downloaded']);
            same('webp-dark2', file_get_contents($root . $dark));
        });
    },
    'темна пара: на сторінці дві картинки з класами теми, без пари — одна' => function () use ($withSite) {
        $withSite(function (string $root) {
            mkdir("{$root}/assets/img", 0755, true);
            $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
            file_put_contents("{$root}/assets/img/a.png", $png);
            file_put_contents("{$root}/assets/img/a.dark.png", $png);
            file_put_contents("{$root}/assets/img/b.png", $png);
            $html = BlogImages::enhance('<p><img src="/assets/img/a.png" alt="A" /></p><p><img src="/assets/img/b.png" alt="B" /></p>', $root);
            check(str_contains($html, 'class="theme-img-light"'), 'немає світлої з класом: ' . $html);
            check((bool) preg_match('#<img[^>]*src="/assets/img/a\.dark\.png\?v=\d+"[^>]*class="theme-img-dark"#', $html), 'немає темної: ' . $html);
            same(3, substr_count($html, '<img'));
            check(!preg_match('#a\.dark[^>]*fetchpriority#', $html), 'темна не має бути пріоритетною');
        });
    },
];
