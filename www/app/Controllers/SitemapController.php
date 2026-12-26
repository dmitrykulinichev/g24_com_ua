<?php

namespace App\Controllers;

use App\Services\Docs2ImageSitemapService;
use App\Services\TelegramService;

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
        echo $this->buildXml();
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
        echo $this->buildXml($site->name);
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

        $xml = $this->buildXml();
        $urlsCount = substr_count($xml, '<url>');
        // САЙТИ РОЗДІЛІВ: окрема мапа кожного посібника на своєму домені (driver., help.)
        $sections = [];
        foreach (\App\SectionSite\SectionSites::all() as $site) {
            $sectionXml = $this->buildXml($site->name);
            $sections[$site->name] = ['site' => $site, 'xml' => $sectionXml, 'urls' => substr_count($sectionXml, '<url>')];
        }

        $written = file_put_contents($this->sitemapPath, $xml) !== false;
        foreach ($sections as $section) {
            $written = $written && file_put_contents($this->sectionSitemapPath($section['site']), $section['xml']) !== false;
        }
        $counts = implode('; ', array_map(fn ($s) => $s['site']->sitemapFile . ': ' . $s['urls'], $sections));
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
        ] + array_merge(...array_map(fn ($name, $s) => [
            "{$name}_urls" => $s['urls'],
            "{$name}_saved" => $this->sectionSitemapPath($s['site']),
        ], array_keys($sections), $sections)));

        // Не змушуємо клієнта чекати ще й на Telegram (до 5с) — завершуємо
        // відповідь тут, якщо середовище дозволяє (PHP-FPM).
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        }

        $this->telegram->sendMessage(
            "🟢 <b>Карта сайту згенерована</b>\nURL у файлі: {$urlsCount}; {$counts}"
        );
    }

    /**
     * [$site]: `main` — основний сайт без посібника водія; `driver` — лише посібник, адресами driver.g24.com.ua.
     */
    private ?\App\Seo\ContentDates $contentDates = null;

    /** lastmod сторінки документації: коли змінився її текст цією мовою (ключ «/docs/vehicles:en»). */
    private function docDate(\App\Docs\DocsStore $store, string $slug, string $locale): string
    {
        $file = $store->pageFile($slug, $locale);

        return $file === null ? date('Y-m-d')
            : $this->contentDates->of($store->pagePath($slug) . ':' . $locale, (string) file_get_contents($file));
    }

    /** Дата найновішої статті блогу будь-якою мовою — lastmod сторінки /blog (не «сьогодні»: Google перестає вірити датам). */
    private function latestPostDate(): string
    {
        $dates = [];
        foreach (\App\I18n\Locale::config()->available() as $locale) {
            foreach (\App\Blog\BlogStore::posts($locale) as $post) {
                $dates[] = substr((string) $post['date'], 0, 10);
            }
        }

        return $dates ? max($dates) : date('Y-m-d');
    }

    protected function buildXml(string $site = 'main'): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
        $baseUrl  = rtrim($_ENV['APP_URL'] ?? ("$protocol://" . $_SERVER['HTTP_HOST']), '/');

        $urls = [];

        // 1. Статичні сторінки (дати вказані вручну: змінили тексти сторінки, у т.ч. lang/*.php — оновити дату, Google бере її з мапи)
        $staticPages = [
            ['loc' => '/',          'lastmod' => '2026-12-02', 'changefreq' => 'weekly',  'priority' => '1.0'],
            ['loc' => '/features',  'lastmod' => '2026-12-02', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => '/target',    'lastmod' => '2026-12-03', 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => '/pricing',   'lastmod' => '2026-12-03', 'changefreq' => 'weekly',  'priority' => '0.9'],
            ['loc' => '/contacts',  'lastmod' => '2025-10-01', 'changefreq' => 'yearly',  'priority' => '0.7'],
            ['loc' => '/blog',      'lastmod' => $this->latestPostDate(), 'changefreq' => 'daily',  'priority' => '0.8'],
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
                    'lastmod'    => $page['lastmod'],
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

        // 1a. Рубрики блогу (/blog/<рубрика>) — мовами, де в рубриці є статті; lastmod — найновіша стаття рубрики
        foreach (\App\Blog\BlogCategory::ALL as $category) {
            $alternates = \App\I18n\LocalizedUrl::alternates("/blog/{$category}");
            foreach ($alternates as $locale => $loc) {
                $posts = \App\Blog\BlogStore::postsIn($locale, $category);
                if ($posts === []) {
                    continue;
                }
                $urls[] = [
                    'loc'        => $loc,
                    'lastmod'    => max(array_map(fn ($p) => substr((string) $p['date'], 0, 10), $posts)),
                    'changefreq' => 'weekly',
                    'priority'   => '0.7',
                    'alternates' => count($alternates) > 1 ? $alternates : [],
                    'images'     => [],
                ];
            }
        }

        // 2. Блог — кожна стаття кожною мовою, якою вона є (app/Blog), з альтернативами й обкладинкою цієї мови
        foreach (\App\I18n\Locale::config()->available() as $locale) {
            foreach (\App\Blog\BlogStore::posts($locale) as $post) {
                $path = '/blog/' . $post['slug'];
                $alternates = \App\I18n\LocalizedUrl::alternates($path);
                if (!isset($alternates[$locale])) {
                    continue; // мова відкрита, але адреси цією мовою немає (стаття лише українською)
                }
                $image = $post['image'] ?? null;
                $urls[] = [
                    'loc'        => $alternates[$locale],
                    'lastmod'    => $post['date'],
                    'changefreq' => 'monthly',
                    'priority'   => '0.8',
                    'alternates' => count($alternates) > 1 ? $alternates : [],
                    'images'     => $image ? [['loc' => str_starts_with($image, 'http') ? $image : $baseUrl . $image]] : [],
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
        $this->contentDates = new \App\Seo\ContentDates();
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
        $urls = array_values(array_filter($urls, fn ($url) => !\App\Seo\NoindexList::has($url['loc'])));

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

        $imageEntries = (new Docs2ImageSitemapService())->getEntries($baseUrl, '/docs');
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
