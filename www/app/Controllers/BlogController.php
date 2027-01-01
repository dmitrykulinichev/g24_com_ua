<?php

namespace App\Controllers;

use App\Blog\BlogArticle;
use App\Blog\BlogCategory;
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

        // Час читання на картках — з тексту статті цією мовою
        $pagedPosts = array_map(function (array $post) use ($locale) {
            $file = BlogStore::file($post['slug'], $locale);
            $post['reading_minutes'] = BlogArticle::readingMinutes($file ? MarkdownService::parseFile($file)['content'] ?? '' : '');
            return $post;
        }, array_slice($posts, ($page - 1) * $perPage, $perPage));

        // Вкладки рубрик — лише ті, де цією мовою є статті, з кількістю; «Усі» — усі статті мови
        $categoryCounts = array_filter(array_combine(
            BlogCategory::ALL,
            array_map(fn ($c) => count(BlogStore::postsIn($locale, $c)), BlogCategory::ALL)
        ));
        $categories = array_keys($categoryCounts);
        $categoryCounts[BlogCategory::ALL_ITEM] = count(BlogStore::posts($locale));

        echo $this->blade->make('blog.index', [
            'meta' => $category
                ? ['title' => t("blog.categories.{$category}.meta_title"), 'description' => t("blog.categories.{$category}.meta_description")]
                : ['title' => t('blog.index.meta_title'), 'description' => t('blog.index.meta_description')],
            'category' => $category,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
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

        // Анонс і обкладинка з menu.json — написані окремо, краще для SEO й прев'ю
        $item = BlogStore::post($slug, $locale);
        // dateModified — справжня зміна цієї мови (BlogDates), а не час файлу: синхронізація перезаписує всі файли
        $data['meta']['updated'] = strtotime($item['updated'] ?? $item['date']);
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

        // Заголовок (h1) — у шапку сторінки, розділи (h2) — у зміст збоку (app/Blog/BlogArticle)
        $article = BlogArticle::outline($htmlContent, $data['meta']['title'] ?? '');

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
            'content' => $article['html'],
            'title' => $article['title'],
            'toc' => $article['toc'],
            'cover' => BlogArticle::cover($item['image'] ?? null, $htmlContent),
            'readingMinutes' => BlogArticle::readingMinutes($data['content']),
            'category' => BlogCategory::of($item ?? []),
            'meta' => $data['meta'],
            'newer' => $newer,
            'older' => $older,
            'related' => $related,
        ])->render();
    }
}
