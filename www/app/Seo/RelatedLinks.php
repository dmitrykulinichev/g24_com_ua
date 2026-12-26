<?php

namespace App\Seo;

use App\Blog\BlogStore;
use App\Docs\DocsStore;

/**
 * Перелінковка блогу й документації — без змін у текстах статей (огляд Search Console, 17.12.2026: документація
 * не посилалась на блог, статті — лише на сусідні за датою, і Google не брав частину сторінок у пошук).
 *
 * content/seo-related.json:
 *  - clusters — групи статей із семантичного ядра: main — головні статті групи під її пошукову фразу, posts — решта.
 *    «Читайте також»: спершу головні статті групи (на них збирається вага посилань), потім сусіди по групі, далі —
 *    статті зі спільними тегами;
 *  - docs — адреса сторінки документації → статті на ту саму тему; з нього ж «стаття → документація».
 * Файлу немає чи він битий — блоків просто немає (сторінки працюють як раніше).
 */
final class RelatedLinks
{
    private static ?array $data = null;

    public static function file(): string
    {
        return dirname(__DIR__, 2) . '/content/seo-related.json';
    }

    /** Статті блогу (мовою сторінки, лише наявні) для сторінки документації: list<{slug, title}>. */
    public static function postsForDoc(string $docPath, string $locale): array
    {
        $posts = [];
        foreach (self::docsMap()[$docPath] ?? [] as $slug) {
            if ($post = BlogStore::post($slug, $locale)) {
                $posts[] = ['slug' => $slug, 'title' => $post['title']];
            }
        }

        return $posts;
    }

    /** Сторінки документації, що посилаються на статтю: list<{path, title}> (назва — мовою сайту). */
    public static function docsForPost(string $slug, int $limit = 3): array
    {
        $paths = [];
        foreach (self::docsMap() as $path => $slugs) {
            if (is_array($slugs) && in_array($slug, $slugs, true)) {
                $paths[] = $path;
            }
        }
        $store = DocsStore::help();
        $locale = \App\I18n\Locale::current();
        $default = \App\I18n\Locale::config()->default();
        $titles = self::docTitles();
        $docs = [];
        foreach ($paths as $path) {
            $slug = substr($path, strlen($store->basePath()) + 1);
            if (!isset($titles[$path]) || !in_array($locale, $store->pageLocales($slug) ?? [], true)) {
                continue; // сторінки немає цією мовою — не ведемо на іншомовну
            }
            // Меню документації без перекладів назв: іншою мовою — заголовок H1 перекладеного файлу
            $title = $locale === $default ? $titles[$path] : (self::h1($store->pageFile($slug, $locale)) ?? $titles[$path]);
            // Посібник персоналу — на своєму домені: посилання одразу туди, без переадресації з основного сайту
            $docs[] = ['path' => $path, 'url' => \App\SectionSite\SectionSites::help()->sectionUrl(lurl($path)) ?? lurl($path), 'title' => $title];
        }

        return array_slice($docs, 0, $limit);
    }

    /**
     * «Читайте також» (до $limit статей тієї ж мови): головні статті груп ядра, де є стаття → решта статей цих груп →
     * статті зі спільними тегами (рівні — новіші вище). Без самої статті; $exclude (сусідні за датою, вони вже є в
     * навігації) пропускаються, крім головних статей групи.
     */
    public static function relatedPosts(string $slug, string $locale, array $exclude = [], int $limit = 3): array
    {
        $posts = [];
        foreach (BlogStore::posts($locale) as $i => $post) {
            $posts[$post['slug']] = $post + ['order' => $i];
        }
        $mains = $siblings = [];
        foreach (self::clusters() as $cluster) {
            $members = array_merge($cluster['main'], $cluster['posts']);
            if (in_array($slug, $members, true)) {
                $mains = array_merge($mains, $cluster['main']);
                $siblings = array_merge($siblings, $cluster['posts']);
            }
        }
        // Наявні цією мовою, новіші вище
        $byDate = function (array $slugs) use ($posts): array {
            $list = array_values(array_unique(array_filter($slugs, fn ($s) => isset($posts[$s]))));
            usort($list, fn ($a, $b) => $posts[$a]['order'] <=> $posts[$b]['order']);

            return $list;
        };

        $picked = [];
        $add = function (string $s, bool $main = false) use (&$picked, $slug, $exclude, $posts) {
            if ($s !== $slug && isset($posts[$s]) && !in_array($s, $picked, true) && ($main || !in_array($s, $exclude, true))) {
                $picked[] = $s;
            }
        };
        foreach ($byDate($mains) as $s) {
            $add($s, true);
        }
        foreach ($byDate($siblings) as $s) {
            $add($s);
        }
        // Доповнення — спільні теги
        $tags = array_map('mb_strtolower', $posts[$slug]['tags'] ?? []);
        $scored = [];
        foreach ($posts as $s => $post) {
            $common = count(array_intersect($tags, array_map('mb_strtolower', $post['tags'] ?? [])));
            if ($common > 0) {
                $scored[] = [$common, $post['order'], $s];
            }
        }
        usort($scored, fn ($a, $b) => [$b[0], $a[1]] <=> [$a[0], $b[1]]);
        foreach ($scored as [, , $s]) {
            $add($s);
        }

        return array_map(fn ($s) => ['slug' => $s, 'title' => $posts[$s]['title']], array_slice($picked, 0, $limit));
    }

    /**
     * Назви сторінок документації мовою сайту: адреса → назва з розділом, бо «Налаштування» чи «Водії» є в кількох
     * розділах («Інтеграція Uklon: Водії», «Профіль: Розсилки»). Перший розділ («Основний функціонал») — без префікса.
     */
    private static function docTitles(): array
    {
        $store = DocsStore::help();
        $titles = [];
        foreach ($store->rawMenu() as $g => $group) {
            $groupTitle = $g === 0 ? null : (DocsStore::localize($group)['title'] ?? null);
            foreach ($group['items'] ?? [] as $item) {
                $itemTitle = DocsStore::localize($item)['title'] ?? $item['slug'];
                if (!empty($item['slug'])) {
                    $titles[$store->pagePath($item['slug'])] = $groupTitle && $groupTitle !== $itemTitle ? "{$groupTitle}: {$itemTitle}" : $itemTitle;
                }
                foreach ($item['tabs'] ?? [] as $tab) {
                    if (!empty($tab['slug'])) {
                        $titles[$store->pagePath($tab['slug'])] = $itemTitle . ': ' . (DocsStore::localize($tab)['title'] ?? $tab['slug']);
                    }
                }
            }
        }

        return $titles;
    }

    private static function h1(?string $file): ?string
    {
        $text = $file !== null && is_file($file) ? (string) file_get_contents($file) : '';

        return preg_match('/^#\s+(.+)$/m', $text, $m) ? trim($m[1]) : null;
    }

    /** @return array<string, list<string>> адреса документації → slug статей */
    /**
     * Сторінка посібника персоналу → статті. Ключі файлу — адреси старої документації («/docs/…»): переносяться на
     * сторінку посібника, що її замінила (App\Docs\LegacyDocs), статті кількох старих сторінок зливаються.
     */
    private static function docsMap(): array
    {
        $docs = self::data()['docs'] ?? [];
        $map = [];
        foreach (is_array($docs) ? array_filter($docs, 'is_array') : [] as $path => $slugs) {
            $help = str_starts_with($path, '/docs') ? \App\Docs\LegacyDocs::helpPath($path) : $path;
            $map[$help] = array_values(array_unique([...($map[$help] ?? []), ...$slugs]));
        }

        return $map;
    }

    /** @return list<array{main: list<string>, posts: list<string>}> */
    private static function clusters(): array
    {
        $clusters = [];
        foreach (self::data()['clusters'] ?? [] as $c) {
            if (is_array($c)) {
                $clusters[] = ['main' => array_values((array) ($c['main'] ?? [])), 'posts' => array_values((array) ($c['posts'] ?? []))];
            }
        }

        return $clusters;
    }

    private static function data(): array
    {
        if (self::$data === null) {
            $data = is_file(self::file()) ? json_decode((string) file_get_contents(self::file()), true) : null;
            self::$data = is_array($data) ? $data : [];
        }

        return self::$data;
    }
}
