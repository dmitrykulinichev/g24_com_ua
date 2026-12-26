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
        $perPage = 10;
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

        // Перемикач рубрик — лише ті, де цією мовою є статті
        $categories = array_values(array_filter(\App\Blog\BlogCategory::ALL, fn ($c) => BlogStore::postsIn($locale, $c) !== []));

        echo $this->blade->make('blog.index', [
            'meta' => $category
                ? ['title' => t("blog.categories.{$category}.meta_title"), 'description' => t("blog.categories.{$category}.meta_description")]
                : ['title' => t('blog.index.meta_title'), 'description' => t('blog.index.meta_description')],
            'category' => $category,
            'categories' => $categories,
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
            'meta' => $data['meta'],
            'newer' => $newer,
            'older' => $older,
            'related' => $related,
        ])->render();
    }
}
