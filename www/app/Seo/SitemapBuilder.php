<?php

namespace App\Seo;

use App\Blog\BlogCategory;
use App\Blog\BlogImages;
use App\Blog\BlogStore;
use App\I18n\Translator;

/**
 * Вміст карти сайту (sitemap.xml і карти сайтів розділів).
 *
 * Головне правило — lastmod означає «змінився вміст саме цієї адреси», інакше Google перестає зважати на дати:
 *   - додали переклад → нова адреса з датою появи; решта мов статті — теж ця дата (у них з'явилась мовна пара);
 *   - змінили одну мову → нова дата лише в неї; повторна синхронізація без змін — дата та сама;
 *   - зняли статтю чи переклад → адреси в карті немає.
 * Дати статей рахує синхронізація (App\Blog\BlogDates), решти сторінок — ContentDates за відбитком тексту.
 */
final class SitemapBuilder
{
    private ContentDates $contentDates;

    public function __construct(?ContentDates $contentDates = null)
    {
        $this->contentDates = $contentDates ?? new ContentDates();
    }

    /** lastmod сторінки документації: коли змінився її текст цією мовою (ключ «/docs/vehicles:en»). */
    private function docDate(\App\Docs\DocsStore $store, string $slug, string $locale): string
    {
        $file = $store->pageFile($slug, $locale);

        return $file === null ? date('Y-m-d')
            : $this->contentDates->of($store->pagePath($slug) . ':' . $locale, (string) file_get_contents($file));
    }

    /**
     * lastmod сторінки сайту: коли змінились її тексти цією мовою (розділ lang/<мова>.php) — правка російської версії
     * не зсуває дату української. Дату руками оновлювати не треба.
     */
    private function textDate(string $path, string $section, string $locale): string
    {
        return $this->contentDates->of("{$path}:{$locale}", json_encode(Translator::get($section, [], $locale), JSON_UNESCAPED_UNICODE));
    }

    /** lastmod списку статей (/blog, рубрика): коли змінився сам список цією мовою — нова стаття, заголовок, анонс. */
    private function listDate(string $path, string $locale, array $posts): string
    {
        return $this->contentDates->of("{$path}:{$locale}", json_encode(
            array_map(fn ($p) => [$p['slug'], $p['title'] ?? '', $p['preview'] ?? ''], $posts),
            JSON_UNESCAPED_UNICODE
        ));
    }

    /** Картинки статті для Google Зображень: обкладинка цієї мови й світлі скріни з тексту — ті адреси, що на сторінці. */
    private function postImages(array $post, string $locale, string $baseUrl): array
    {
        $file = BlogStore::file($post['slug'], $locale);
        $paths = [$post['image'] ?? null, ...($file ? BlogImages::paths((string) file_get_contents($file)) : [])];

        return array_map(
            fn ($path) => ['loc' => str_starts_with($path, 'http') ? $path : $baseUrl . $path],
            array_values(array_unique(array_filter($paths)))
        );
    }

    /**
     * [$site]: `main` — основний сайт без посібника водія; `driver` — лише посібник, адресами driver.g24.com.ua.
     */
    public function build(string $site = 'main'): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
        $baseUrl  = rtrim($_ENV['APP_URL'] ?? ("$protocol://" . $_SERVER['HTTP_HOST']), '/');

        $urls = [];

        // 1. Статичні сторінки: lastmod — за текстами сторінки ('text' — розділ lang/*.php), кожна мова окремо
        $staticPages = [
            ['loc' => '/',          'text' => 'landing', 'changefreq' => 'weekly',  'priority' => '1.0'],
            ['loc' => '/features',  'text' => 'features', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => '/target',    'text' => 'target', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => '/pricing',   'text' => 'pricing', 'changefreq' => 'weekly',  'priority' => '0.9'],
            ['loc' => '/contacts',  'text' => 'contacts', 'changefreq' => 'yearly',  'priority' => '0.7'],
            ['loc' => '/blog',      'changefreq' => 'daily',  'priority' => '0.8'],
            // Посібник персоналу (help.g24.com.ua) замість старої документації /docs (App\Docs\LegacyDocs)
            ['loc' => '/help',      'lastmod' => '2026-12-26', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => '/driver',    'lastmod' => '2026-11-11', 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        // Перекладені сторінки — кожною відкритою мовою з альтернативами (hreflang); решта — українською (app/I18n)
        // Скріни сторінки (content/screens.json) — той файл, що бачить сторінка цією мовою (не знято — українська)
        $screens = \App\Screens\ScreenRegistry::instance();
        foreach ($staticPages as $page) {
            $alternates = \App\I18n\LocalizedUrl::alternates($page['loc']);
            foreach ($alternates as $locale => $loc) {
                $urls[] = [
                    'loc'        => $loc,
                    'lastmod'    => match (true) {
                        isset($page['text']) => $this->textDate($page['loc'], $page['text'], $locale),
                        $page['loc'] === '/blog' => $this->listDate('/blog', $locale, BlogStore::posts($locale)),
                        default => $page['lastmod'],
                    },
                    'changefreq' => $page['changefreq'],
                    'priority'   => $page['priority'],
                    'alternates' => count($alternates) > 1 ? $alternates : [],
                    'images'     => array_map(
                        fn ($id) => ['loc' => $baseUrl . $screens->image($id, $locale)['path']],
                        $screens->forPage($page['loc'])
                    ),
                ];
            }
        }

        // 1a. Рубрики блогу (/blog/<рубрика>) — мовами, де в рубриці є статті; lastmod — зміна списку
        foreach (BlogCategory::ALL as $category) {
            $alternates = \App\I18n\LocalizedUrl::alternates("/blog/{$category}");
            foreach ($alternates as $locale => $loc) {
                $posts = BlogStore::postsIn($locale, $category);
                if ($posts === []) {
                    continue;
                }
                $urls[] = [
                    'loc'        => $loc,
                    'lastmod'    => $this->listDate("/blog/{$category}", $locale, $posts),
                    'changefreq' => 'weekly',
                    'priority'   => '0.7',
                    'alternates' => count($alternates) > 1 ? $alternates : [],
                    'images'     => [],
                ];
            }
        }

        // 2. Блог — кожна стаття кожною мовою, якою вона є (app/Blog), з альтернативами, обкладинкою і скрінами цієї мови
        foreach (\App\I18n\Locale::config()->available() as $locale) {
            foreach (BlogStore::posts($locale) as $post) {
                $path = '/blog/' . $post['slug'];
                $alternates = \App\I18n\LocalizedUrl::alternates($path);
                if (!isset($alternates[$locale])) {
                    continue; // мова відкрита, але адреси цією мовою немає (стаття лише українською)
                }
                $urls[] = [
                    'loc'        => $alternates[$locale],
                    // Коли змінилась саме ця мова статті (BlogDates); кеш до першої синхронізації — дата публікації
                    'lastmod'    => $post['lastmod'] ?? $post['date'],
                    'changefreq' => 'monthly',
                    'priority'   => '0.8',
                    'alternates' => count($alternates) > 1 ? $alternates : [],
                    'images'     => $this->postImages($post, $locale, $baseUrl),
                ];
            }
        }

        // 3. Документація (content/docs2, шлях /docs) і посібник водія (content/driver, шлях /driver) — кожна
        //    сторінка кожною мовою, якою вона є (app/Docs), з альтернативами й скрінами з реєстру мовою цієї адреси
        //    (документація без перекладу — лише українською). Головні розділів — серед статичних сторінок вище.
        $docPages = [];
        // Стара документація (/docs-archive) — прихована, у мапах її немає (App\Docs\LegacyDocs)
        foreach ([\App\Docs\DocsStore::help(), \App\Docs\DocsStore::driver()] as $store) {
            foreach ($store->slugs() as $docSlug) {
                if ($store->pageLocales($docSlug) !== null) {
                    $docPages[] = [$store, $docSlug];
                }
            }
        }
        foreach ($docPages as [$store, $docSlug]) {
            $path = $store->pagePath($docSlug);
            $alternates = \App\I18n\LocalizedUrl::alternates($path);
            foreach ($alternates as $locale => $loc) {
                $urls[] = [
                    'loc'        => $loc,
                    // Справжня дата зміни тексту сторінки цією мовою, не «сьогодні» (App\Seo\ContentDates)
                    'lastmod'    => $this->docDate($store, $docSlug, $locale),
                    'changefreq' => 'monthly',
                    'priority'   => '0.7',
                    'alternates' => count($alternates) > 1 ? $alternates : [],
                    'images'     => array_map(
                        fn ($id) => ['loc' => $baseUrl . $screens->image($id, $locale)['path']],
                        $screens->forPage($path)
                    ),
                ];
            }
        }

        $this->contentDates->save();

        // Закриті від пошуку адреси (суперпарк → «SEO: закриті від пошуку», app/Seo/NoindexList) — не в карті сайту
        $urls = array_values(array_filter($urls, fn ($url) => !NoindexList::has($url['loc'])));

        // САЙТИ РОЗДІЛІВ (app/SectionSite): мапи окремі — посібник лише в мапі свого домену і його адресами
        $urls = array_values(array_filter(
            $urls,
            fn ($url) => (\App\SectionSite\SectionSites::forUrl($url['loc'])?->name ?? 'main') === $site
        ));
        if ($site !== 'main') {
            $section = \App\SectionSite\SectionSites::all()[$site];
            foreach ($urls as &$url) {
                $url['loc'] = $section->sitemapUrl($url['loc']);
                $url['alternates'] = array_map([$section, 'sitemapUrl'], $url['alternates']);
            }
            unset($url);
        }

        $imageEntries = (new \App\Services\Docs2ImageSitemapService())->getEntries($baseUrl, '/docs');
        $imageIndex   = [];
        foreach ($imageEntries as $entry) {
            $imageIndex[$entry['loc']] = $entry['images'];
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
        $xml .= '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"' . "\n";
        $xml .= '        xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . $url['lastmod'] . "</lastmod>\n";
            $xml .= "    <changefreq>" . $url['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $url['priority'] . "</priority>\n";
            foreach ($url['alternates'] ?? [] as $altLocale => $altLoc) {
                $hreflang = \App\I18n\Locale::config()->meta($altLocale, 'hreflang');
                $xml .= '    <xhtml:link rel="alternate" hreflang="' . $hreflang . '" href="' . htmlspecialchars($altLoc) . '"/>' . "\n";
            }
            foreach (array_merge($url['images'] ?? [], $imageIndex[$url['loc']] ?? []) as $img) {
                $xml .= "    <image:image>\n";
                $xml .= "      <image:loc>" . htmlspecialchars($img['loc']) . "</image:loc>\n";
                $xml .= "    </image:image>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }
}
