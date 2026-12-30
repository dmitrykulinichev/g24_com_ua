<?php

namespace App\Controllers;

use App\Blog\BlogStore;
use App\Services\MarkdownService;

/**
 * Сторінки блогу (/blog, /blog/{slug}) мовою сторінки з файлового кешу (app/Blog/BlogStore): є стаття цією
 * мовою — показуємо її, немає — українську (canonical тоді веде на українську адресу, LocalizedUrl).
 */
class BlogController
{
    protected $blade;

    /**
     * Вигляд рубрик (App\Blog\BlogCategory) у списку й статті: іконка (partials/icon), мітка (badge), колір іконки
     * у вкладці (dot) лінія активної вкладки (bar) і градієнт заглушки, коли в статті немає обкладинки (cover). Класи повністю тут — Tailwind сканує контролери. 'all' — «Усі».
     */
    public const CATEGORY_STYLES = [
        'all' => ['icon' => 'squares', 'cover' => 'from-slate-700 to-slate-900', 'badge' => 'bg-slate-100 text-slate-700 ring-slate-600/20 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700', 'dot' => 'text-slate-500 dark:text-slate-400', 'bar' => 'bg-slate-900 dark:bg-white'],
        'guides' => ['icon' => 'light-bulb', 'cover' => 'from-emerald-400 to-teal-600', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20', 'dot' => 'text-emerald-500', 'bar' => 'bg-emerald-500'],
        'news' => ['icon' => 'newspaper', 'cover' => 'from-amber-400 to-orange-500', 'badge' => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20', 'dot' => 'text-amber-500', 'bar' => 'bg-amber-500'],
        'updates' => ['icon' => 'sparkles', 'cover' => 'from-blue-500 to-indigo-600', 'badge' => 'bg-blue-50 text-blue-700 ring-blue-600/20 dark:bg-blue-500/10 dark:text-blue-300 dark:ring-blue-400/20', 'dot' => 'text-blue-500', 'bar' => 'bg-primary'],
    ];

    public function __construct()
    {
        $this->blade = new \Jenssegers\Blade\Blade(__DIR__ . '/../../views', __DIR__ . '/../../storage/cache');
    }

    /** Статті мовою; дата — timestamp (так чекають шаблони). */
    protected function getList(string $locale): array
    {
        return array_map(fn ($post) => ['date' => strtotime($post['date'])] + $post, BlogStore::posts($locale));
    }

    /** Список статей: усі (/blog) або рубрики (/blog/<рубрика>, App\Blog\BlogCategory). */
    public function index(?string $category = null)
    {
        $perPage = 12; // перша сторінка-мозаїка: головна + 2 поруч + сітка 3×3
        $path = $category ? "/blog/{$category}" : '/blog';
        $locale = BlogStore::contentLocale($path);
        $posts = array_map(fn ($post) => ['date' => strtotime($post['date'])] + $post, BlogStore::postsIn($locale, $category)); // новіші зверху
        if ($category && $posts === []) {
            // Порожня рубрика — сторінки немає (і в мапі сайту її немає), щоб Google не бачив порожніх сторінок
            http_response_code(404);
            echo $this->blade->make('errors.404')->render();
            return;
        }

        $totalPosts = count($posts);
        $totalPages = max(1, (int) ceil($totalPosts / $perPage));

        $page = (int) ($_GET['page'] ?? 1);
        $page = max(1, min($page, $totalPages));

        $pagedPosts = array_slice($posts, ($page - 1) * $perPage, $perPage);
        // Час читання на картках — з тексту статті цією мовою
        foreach ($pagedPosts as &$pagedPost) {
            $file = BlogStore::file($pagedPost['slug'], $locale);
            $pagedPost['reading_minutes'] = $file ? self::readingMinutes(MarkdownService::parseFile($file)['content'] ?? '') : 1;
        }
        unset($pagedPost);

        // Перемикач рубрик — лише ті, де цією мовою є статті
        $categories = array_values(array_filter(\App\Blog\BlogCategory::ALL, fn ($c) => BlogStore::postsIn($locale, $c) !== []));
        // Скільки статей у кожній рубриці (і всього) — числа на плитках рубрик
        $categoryCounts = ['all' => count(BlogStore::posts($locale))];
        foreach ($categories as $c) {
            $categoryCounts[$c] = count(BlogStore::postsIn($locale, $c));
        }

        echo $this->blade->make('blog.index', [
            'meta' => $category
                ? ['title' => t("blog.categories.{$category}.meta_title"), 'description' => t("blog.categories.{$category}.meta_description")]
                : ['title' => t('blog.index.meta_title'), 'description' => t('blog.index.meta_description')],
            'category' => $category,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'categoryStyles' => self::CATEGORY_STYLES,
            'basePath' => $path,
            'posts' => $pagedPosts,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ])->render();
    }

    public function show($slug)
    {
        $locale = BlogStore::contentLocale("/blog/{$slug}");
        $path = BlogStore::file($slug, $locale);
        $data = $path ? MarkdownService::parseFile($path) : null;

        if (!$data) {
            // Стара адреса з датою (/blog/2026-02-23-vehicle-transfer) → нинішня (/blog/vehicle-transfer), якщо стаття є
            if (preg_match('/^\d{4}-\d{2}-\d{2}-(.+)$/', $slug, $m) && BlogStore::file($m[1], $locale)) {
                header('Location: ' . lurl('/blog/' . $m[1]), true, 301);
                return;
            }
            http_response_code(404);
            echo $this->blade->make('errors.404')->render();
            return;
        }

        $data['meta']['updated'] = filemtime($path);

        // Анонс і обкладинка з menu.json — написані окремо, краще для SEO й прев'ю
        $item = BlogStore::post($slug, $locale);
        if (!empty($item['preview'])) {
            $data['meta']['description'] = $item['preview'];
        }
        if (!empty($item['image'])) {
            $data['meta']['image'] = $item['image'];
        }

        // escapeMarkup=true: контент статей редагується через адмінку СААС — сирий HTML у markdown
        // екранується, щоб автор не міг вставити <script>, який виконається у відвідувачів сайту.
        $htmlContent = MarkdownService::render($data['content'], true);
        // Картинки тексту: розміри, пріоритет першої, webp якщо є (app/Blog/BlogImages)
        $htmlContent = \App\Blog\BlogImages::enhance($htmlContent);

        // Заголовок статті (перший h1 тексту) — у шапку сторінки, а не в потік тексту
        $title = $data['meta']['title'] ?? '';
        $htmlContent = preg_replace_callback('/<h1\b[^>]*>(.*?)<\/h1>/is', function (array $m) use (&$title) {
            $title = html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return '';
        }, $htmlContent, 1);

        // Зміст статті: якорі на розділи (h2), список — у бічну колонку
        $toc = [];
        $htmlContent = preg_replace_callback('/<h2>(.*?)<\/h2>/is', function (array $m) use (&$toc) {
            $id = 'section-' . (count($toc) + 1);
            $toc[] = ['id' => $id, 'title' => html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8')];
            return '<h2 id="' . $id . '">' . $m[1] . '</h2>';
        }, $htmlContent);

        $readingMinutes = self::readingMinutes($data['content']);

        // Навігація — серед статей тієї ж мови
        $posts = $this->getList($locale);
        $newer = null; $older = null;
        foreach ($posts as $i => $post) {
            if ($post['slug'] === $slug) {
                $newer = $posts[$i - 1] ?? null;
                $older = $posts[$i + 1] ?? null;
                break;
            }
        }

        // Перелінковка під статтею: документація на цю тему й «Читайте також» (App\Seo\RelatedLinks)
        $related = [
            // Останнім — сторінка можливостей з анкором головного запиту («система управління автопарком»)
            ['title' => t('blog.post.docs'), 'links' => [...array_map(
                fn ($d) => ['href' => $d['url'], 'title' => $d['title']],
                \App\Seo\RelatedLinks::docsForPost($slug)
            ), ['href' => lurl('/features'), 'title' => t('blog.post.features')]]],
            ['title' => t('blog.post.related'), 'links' => array_map(
                fn ($p) => ['href' => lurl('/blog/' . $p['slug']), 'title' => $p['title']],
                \App\Seo\RelatedLinks::relatedPosts($slug, $locale, array_filter([$newer['slug'] ?? null, $older['slug'] ?? null]))
            )],
        ];

        echo $this->blade->make('blog.post', [
            'slug' => $slug,
            'content' => $htmlContent,
            'title' => $title,
            'toc' => $toc,
            'readingMinutes' => $readingMinutes,
            'category' => \App\Blog\BlogCategory::of($item ?? []),
            'categoryStyles' => self::CATEGORY_STYLES,
            'image' => $item['image'] ?? null,
            'meta' => $data['meta'],
            'newer' => $newer,
            'older' => $older,
            'related' => $related,
        ])->render();
    }

    /** Час читання, хв: ~200 слів за хвилину; розмітку markdown (посилання, картинки) не рахуємо. */
    private static function readingMinutes(string $markdown): int
    {
        $text = preg_replace(['/!\[[^\]]*\]\([^)]*\)/u', '/\]\([^)]*\)/u', '/[#*_>`|\[\]-]+/u'], ' ', $markdown);
        $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words) / 200));
    }
}
