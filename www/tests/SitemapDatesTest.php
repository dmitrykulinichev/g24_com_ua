<?php

use App\Blog\BlogDates;
use App\Blog\BlogStore;
use App\Blog\BlogSync;
use App\I18n\Locale;
use App\I18n\LocaleConfig;
use App\I18n\LocalizedUrl;
use App\I18n\Translator;
use App\Seo\ContentDates;
use App\Seo\SitemapBuilder;

/** Карта сайту за сценаріями редакції: lastmod змінюється тоді й лише там, де змінився вміст адреси. */

$world = function (callable $scenario): void {
    $root = sys_get_temp_dir() . '/sitemap-test-' . bin2hex(random_bytes(4));
    mkdir("{$root}/content/blog", 0755, true);
    Locale::useConfig(LocaleConfig::load([
        'default' => 'uk',
        'locales' => ['uk' => ['hreflang' => 'uk'], 'en' => ['hreflang' => 'en'], 'ru' => ['hreflang' => 'ru']],
        'public' => ['uk', 'en', 'ru'], 'localized_paths' => ['/', '/features'], 'preview' => false,
    ]));
    BlogStore::useRoot($root);
    LocalizedUrl::forgetContent();
    LocalizedUrl::registerContent('blog', [BlogStore::class, 'localesOfPath']);
    $_ENV['APP_URL'] = 'https://g24.com.ua';

    // Синхронізація + карта в указаний день → [адреса => [lastmod, hreflang-мови, картинки]]
    $day = function (string $today, array $posts, ?callable $fetch = null) use ($root): array {
        $fetch ??= fn (string $url) => ['png-' . basename($url), 'image/png'];
        $report = (new BlogSync($fetch, new BlogDates(new ContentDates("{$root}/blog-dates.json", "{$root}/seed.json", $today))))->run($posts);
        $xml = (new SitemapBuilder(new ContentDates("{$root}/dates.json", "{$root}/seed.json", $today)))->build();
        check(simplexml_load_string($xml) !== false, 'карта — правильний XML');
        $urls = [];
        preg_match_all('#<url>(.*?)</url>#s', $xml, $blocks);
        foreach ($blocks[1] as $block) {
            preg_match('#<loc>https://g24\.com\.ua([^<]*)</loc>#', $block, $loc);
            preg_match('#<lastmod>([^<]+)#', $block, $mod);
            preg_match_all('#hreflang="(\w+)"#', $block, $langs);
            preg_match_all('#<image:loc>([^<]+)#', $block, $images);
            check(!isset($urls[$loc[1]]), "адреса двічі: {$loc[1]}");
            $urls[$loc[1]] = ['mod' => $mod[1], 'langs' => $langs[1], 'images' => $images[1], 'report' => $report];
        }

        return $urls;
    };
    try {
        $scenario($day, $root);
    } finally {
        exec('rm -rf ' . escapeshellarg($root));
        BlogStore::useRoot(null);
        LocalizedUrl::forgetContent();
        Locale::useConfig(null);
        Translator::useDirectory(null);
    }
};
$img = 'https://93.184.216.34/';
$post = fn (array $extra = [], array $translations = []) => $extra + [
    'slug' => 'shift', 'title' => 'Зміна', 'excerpt' => 'Анонс', 'published_at' => '2026-10-01', 'tags' => [], 'category' => 'guides',
    'content' => "Текст\n\n![Скрін]({$img}uk-shot)", 'cover_image' => "{$img}uk-cover", 'translations' => $translations,
];
$tr = fn (string $text, ?string $cover = null) => ['title' => "T {$text}", 'excerpt' => 'E', 'content' => $text, 'cover_image' => $cover];

return [
    'карта: нова стаття — дата появи; повторна синхронізація без змін дату не зсуває' => fn () => $world(function ($day) use ($post) {
        same('2026-10-01', $day('2026-10-01', [$post()])['/blog/shift']['mod']);
        same('2026-10-01', $day('2026-10-09', [$post()])['/blog/shift']['mod']);
    }),

    'карта: додали переклад — нова адреса й пара hreflang в обох; dateModified української той самий' => fn () => $world(function ($day) use ($post, $tr) {
        $day('2026-10-01', [$post()]);
        $urls = $day('2026-10-05', [$post([], ['en' => $tr('Text')])]);
        same('2026-10-05', $urls['/en/blog/shift']['mod']);
        same(['uk', 'en'], $urls['/blog/shift']['langs']);
        same(['uk', 'en'], $urls['/en/blog/shift']['langs']);
        same('2026-10-05', $urls['/blog/shift']['mod'], 'українську теж перечитати: у неї нова мовна пара');
        same('2026-10-01', BlogStore::post('shift', 'uk')['updated'], 'сам український текст не мінявся');
        check(!isset($urls['/ru/blog/shift']), 'російської ще немає');
    }),

    'карта: змінили переклад — нова дата лише в цієї мови' => fn () => $world(function ($day) use ($post, $tr) {
        $day('2026-10-01', [$post([], ['en' => $tr('Text'), 'ru' => $tr('Текст')])]);
        $urls = $day('2026-10-07', [$post([], ['en' => $tr('Text fixed'), 'ru' => $tr('Текст')])]);
        same(['2026-10-01', '2026-10-07', '2026-10-01'], [$urls['/blog/shift']['mod'], $urls['/en/blog/shift']['mod'], $urls['/ru/blog/shift']['mod']]);
    }),

    'карта: змінили українську — переклади не чіпаємо; заголовок і анонс — теж зміна' => fn () => $world(function ($day) use ($post, $tr) {
        $en = ['en' => $tr('Text')];
        $day('2026-10-01', [$post([], $en)]);
        $urls = $day('2026-10-02', [$post(['content' => 'Новий текст'], $en)]);
        same(['2026-10-02', '2026-10-01'], [$urls['/blog/shift']['mod'], $urls['/en/blog/shift']['mod']]);
        same('2026-10-03', $day('2026-10-03', [$post(['content' => 'Новий текст', 'title' => 'Інша'], $en)])['/blog/shift']['mod']);
        same('2026-10-04', $day('2026-10-04', [$post(['content' => 'Новий текст', 'title' => 'Інша', 'excerpt' => 'Інший'], $en)])['/blog/shift']['mod']);
    }),

    'карта: зображення — обкладинка й скріни своєї мови; нова обкладинка — нова дата й нова адреса' => fn () => $world(function ($day) use ($post, $tr, $img) {
        $en = ['en' => $tr("Text\n\n![Shot]({$img}en-shot \"dark:{$img}en-dark\")", "{$img}en-cover")];
        $first = $day('2026-10-01', [$post([], $en)]);
        same(2, count($first['/blog/shift']['images']));
        same(2, count($first['/en/blog/shift']['images']), 'обкладинка і скрін, без темної версії');
        foreach ($first['/en/blog/shift']['images'] as $url) {
            check(str_contains($url, '/synced/en/shift/') && !str_contains($url, '.dark.'), $url);
        }
        $next = $day('2026-10-06', [$post(['cover_image' => "{$img}uk-cover-2"], $en)]);
        same(['2026-10-06', '2026-10-01'], [$next['/blog/shift']['mod'], $next['/en/blog/shift']['mod']]);
        check($next['/blog/shift']['images'][0] !== $first['/blog/shift']['images'][0], 'у карті — нова обкладинка');
    }),

    'карта: теги, рубрика, темні скріни, переноси рядків — не зміна статті' => fn () => $world(function ($day) use ($post, $img) {
        $day('2026-10-01', [$post()]);
        $urls = $day('2026-10-08', [$post(['tags' => ['Uklon'], 'category' => 'news', 'content' => "Текст  \r\n\r\n![Скрін]({$img}uk-shot \"dark:{$img}uk-dark\")\n"])]);
        same('2026-10-01', $urls['/blog/shift']['mod']);
    }),

    'карта: збій завантаження картинки й відновлення дату не зсувають' => fn () => $world(function ($day) use ($post) {
        $day('2026-10-01', [$post()], fn () => null);
        same('2026-10-01', $day('2026-10-02', [$post()])['/blog/shift']['mod']);
    }),

    'карта: прибрали переклад — адреси немає, у решти нова пара; зняли статтю — немає жодної; повернули без змін — стара дата тексту' => fn () => $world(function ($day) use ($post, $tr) {
        $other = ['slug' => 'other', 'title' => 'Інша', 'published_at' => '2026-09-01', 'content' => 'Т', 'translations' => []];
        $day('2026-10-01', [$post([], ['en' => $tr('Text')]), $other]);
        $urls = $day('2026-10-03', [$post(), $other]);
        check(!isset($urls['/en/blog/shift']), 'англійської адреси немає');
        same([], $urls['/blog/shift']['langs']);
        same('2026-10-03', $urls['/blog/shift']['mod']);
        check(!isset($day('2026-10-04', [$other])['/blog/shift']), 'знятої статті немає');
        $day('2026-10-05', [$post(), $other]);
        same('2026-10-01', BlogStore::post('shift', 'uk')['updated']);
    }),

    'карта: правили до публікації за розкладом — дата не раніша за публікацію; стартові дати — з seed' => fn () => $world(function ($day, $root) use ($post) {
        file_put_contents("{$root}/seed.json", json_encode(['/blog/shift:uk' => '2026-09-20', '/blog/shift:locales' => '2026-09-20', '/blog/old:uk' => '2026-09-25', '/blog/old:locales' => '2026-09-10']));
        $old = $post(['slug' => 'old', 'published_at' => '2026-01-01']);
        $urls = $day('2026-10-01', [$post(), $old]);
        same(['2026-10-01', '2026-09-25'], [$urls['/blog/shift']['mod'], $urls['/blog/old']['mod']]);
    }),

    'карта: список /blog — дата зміни списку цією мовою' => fn () => $world(function ($day) use ($post, $tr) {
        $day('2026-10-01', [$post([], ['en' => $tr('Text')])]);
        $new = $post(['slug' => 'second', 'title' => 'Друга', 'published_at' => '2026-10-04']);
        $urls = $day('2026-10-04', [$new, $post([], ['en' => $tr('Text')])]);
        same(['2026-10-04', '2026-10-01'], [$urls['/blog']['mod'], $urls['/en/blog']['mod']]);
        same(['2026-10-04', '2026-10-01'], [$urls['/blog/guides']['mod'], $urls['/en/blog/guides']['mod']]);
    }),

    'карта: сторінка сайту — змінили тексти однієї мови, дата лише в неї' => fn () => $world(function ($day, $root) use ($post) {
        mkdir("{$root}/lang");
        $write = fn ($l, $t) => file_put_contents("{$root}/lang/{$l}.json", json_encode(['features' => ['a' => $t], 'landing' => ['a' => 'x'], 'target' => ['a' => 'x'], 'pricing' => ['a' => 'x'], 'contacts' => ['a' => 'x']]));
        foreach (['uk', 'en', 'ru'] as $l) {
            file_put_contents("{$root}/lang/{$l}.php", "<?php return json_decode(file_get_contents(__DIR__ . '/{$l}.json'), true);");
            $write($l, 'x');
        }
        Translator::useDirectory("{$root}/lang");
        $day('2026-10-01', [$post()]);
        $write('ru', 'нове');
        Translator::flush();
        $urls = $day('2026-10-05', [$post()]);
        same(['2026-10-01', '2026-10-05', '2026-10-01'], [$urls['/features']['mod'], $urls['/ru/features']['mod'], $urls['/ru']['mod']]);
    }),

    'стаття: у карті сайту й на сторінці — картинки, що справді є на диску' => fn () => $world(function ($day, $root) use ($post) {
        foreach ($day('2026-10-01', [$post()])['/blog/shift']['images'] as $url) {
            check(is_file($root . substr($url, strlen('https://g24.com.ua'))), $url);
        }
    }),

    'стаття: обкладинка над текстом — лише коли в тексті немає своїх картинок' => function () {
        same(null, App\Blog\BlogArticle::cover('/a.webp', '<p>x</p><img src="/b.webp">'));
        same(null, App\Blog\BlogArticle::cover(null, '<p>x</p>'));
        same('/a.webp', App\Blog\BlogArticle::cover('/a.webp', '<p>x</p>')['src']);
    },
];
