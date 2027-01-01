<?php

use App\I18n\Locale;
use App\I18n\LocaleConfig;
use App\Screens\ScreenRegistry;

/** Скріни лендінгу (app/Screens, content/screens.json): реєстр, файли, підписи, шаблони, мапа сайту. */

$root = dirname(__DIR__);
$config = fn () => LocaleConfig::load([
    'default' => 'uk',
    'locales' => [
        'uk' => ['hreflang' => 'uk'],
        'en' => ['hreflang' => 'en'],
        'ru' => ['hreflang' => 'ru'],
    ],
    'public' => ['uk', 'en', 'ru'],
    'localized_paths' => ['/'],
    'preview' => false,
]);

// id зі сторінок документації (/docs) і посібника водія (/driver) — menu.json → docFile: [id => [адреса сторінки]]
$docsScreens = function () use ($root): array {
    $used = [];
    foreach (['/docs' => '/content/docs2', '/driver' => '/content/driver', '/help' => '/content/help'] as $base => $dir) {
        $menu = json_decode(file_get_contents($root . $dir . '/menu.json'), true);
        foreach ($menu as $group) {
            foreach ($group['items'] as $item) {
                foreach (array_merge([$item], $item['tabs'] ?? []) as $page) {
                    $file = $root . $dir . '/' . preg_replace('#^_data/#', '', $page['docFile'] ?? '');
                    if (is_file($file)) {
                        // `![](screen:a)` або потік кроками `![](screen:a,b,c)`
                        preg_match_all('/!\[[^\]]*\]\(screen:([a-z0-9-]+(?:,[a-z0-9-]+)*)\)/', file_get_contents($file), $m);
                        foreach ($m[1] as $list) {
                            foreach (explode(',', $list) as $id) {
                                $used[$id][] = "{$base}/{$page['slug']}";
                            }
                        }
                    }
                }
            }
        }
    }

    return $used;
};

// id з усіх @include('partials.screen', ['id' => '…']) у шаблонах і сторінок документації: [id => [де]]
$usedIds = function () use ($root, $docsScreens): array {
    $used = [];
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/views', FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        preg_match_all("/@include\\(\\s*'partials\\.screen'\\s*,\\s*\\[\\s*'id'\\s*=>\\s*'([^']+)'/", file_get_contents($file), $m);
        foreach ($m[1] as $id) {
            $used[$id][] = substr($file, strlen($root) + 1);
        }
    }

    // Скріни в сторінках документації й посібника водія: `![](screen:id)` (Docs2Controller)
    foreach ($docsScreens() as $id => $paths) {
        foreach ($paths as $path) {
            $used[$id][] = $path;
        }
    }

    // Скріни, що підставляються з контролера (розділи «Можливостей»)
    foreach (App\Controllers\FeaturesController::SCREENS as $id) {
        $used[$id][] = 'app/Controllers/FeaturesController.php';
    }

    return $used;
};

$dictionary = fn (string $locale) => require $root . "/lang/{$locale}.php";

return [
    'кожен скрін у шаблонах є в реєстрі' => function () use ($usedIds) {
        $registry = ScreenRegistry::load();
        foreach ($usedIds() as $id => $files) {
            check($registry->has($id), "«{$id}» (" . implode(', ', $files) . ') немає в content/screens.json');
        }
    },

    'кожен скрін з реєстру стоїть хоча б в одному шаблоні' => function () use ($usedIds) {
        $missing = array_diff(ScreenRegistry::load()->ids(), array_keys($usedIds()));
        check(!$missing, 'у шаблонах не використано: ' . implode(', ', $missing));
    },

    'скрін у сторінці документації — і в її pages у реєстрі (мапа сайту)' => function () use ($docsScreens) {
        $registry = ScreenRegistry::load();
        foreach ($docsScreens() as $id => $paths) {
            foreach ($paths as $path) {
                check(
                    $registry->has($id) && in_array($path, $registry->get($id)['pages'] ?? [], true),
                    "«{$id}» стоїть на {$path}, але цієї адреси немає в його pages"
                );
            }
        }
    },

    'кожен скрін знято українською (на неї падають інші мови)' => function () {
        $registry = ScreenRegistry::load();
        foreach ($registry->ids() as $id) {
            check($registry->exists($id, 'uk'), 'немає ' . ScreenRegistry::path($id, 'uk'));
        }
    },

    'у теках мов лише скріни з реєстру (і їхні темні версії), з тією самою назвою' => function () use ($root) {
        $ids = ScreenRegistry::load()->ids();
        foreach (glob($root . '/assets/img/screens/*/*') as $file) {
            // Темна версія скріна ({id}.dark.webp, app/Theme/DarkImage) — того ж скріна з реєстру
            $id = basename($file, (App\Theme\DarkImage::isDark($file) ? App\Theme\DarkImage::SUFFIX : '') . '.webp');
            check(str_ends_with($file, '.webp') && in_array($id, $ids, true), 'зайвий файл ' . substr($file, strlen($root)));
        }
    },

    'підпис (alt) скріна є українською і кожною мовою, якою його знято' => function () use ($dictionary) {
        // Нова сторінка — лише українською; переклад (підписи й скріни разом) — після затвердження
        $registry = ScreenRegistry::load();
        foreach (Locale::config()->supported() as $locale) {
            $alts = $dictionary($locale)['screens'] ?? [];
            foreach ($registry->ids() as $id) {
                if ($locale === 'uk' || $registry->exists($id, $locale)) {
                    check(trim($alts[$id] ?? '') !== '', "немає screens.{$id} у lang/{$locale}.php");
                }
            }
        }
    },

    'підпис кроку (screen_captions) — лише для скрінів із реєстру' => function () use ($dictionary) {
        $registry = ScreenRegistry::load();
        foreach (Locale::config()->supported() as $locale) {
            foreach (array_keys($dictionary($locale)['screen_captions'] ?? []) as $id) {
                check($registry->has($id), "screen_captions.{$id} у lang/{$locale}.php — такого скріна немає в реєстрі");
            }
        }
    },

    'у шаблонах сторінок немає прямих шляхів до скрінів' => function () use ($root) {
        foreach (glob($root . '/views/*.blade.php') as $file) {
            check(
                !preg_match('#/assets/img/(screens|landing|docs)/#', file_get_contents($file)),
                basename($file) . ': картинку — через @include(\'partials.screen\'), не прямим шляхом'
            );
        }
    },

    'картинка мовою сторінки; не знято — українська; розміри з файлу, версія в адресі' => function () use ($config, $root) {
        Locale::useConfig($config());
        $registry = ScreenRegistry::load($root . '/tests/fixtures/screens/screens.json', $root . '/tests/fixtures/screens');

        $en = $registry->image('both', 'en');
        same('/assets/img/screens/en/both.webp', $en['path']);
        same([4, 2], [$en['width'], $en['height']]);
        check(str_starts_with($en['src'], '/assets/img/screens/en/both.webp?v='), 'версія в src: ' . $en['src']);

        same('uk', $registry->image('only-uk', 'en')['locale'], 'не знято англійською');
        same(['uk', 'en'], $registry->locales('both'));
        same(['both', 'only-uk'], $registry->forPage('/'));
        same(['only-uk'], $registry->forPage('/pricing'));

        Locale::useConfig(null);
    },

    'темна версія скріна: тієї ж мови, що й світла; немає — null (світла в обох темах)' => function () use ($config, $root) {
        Locale::useConfig($config());
        $registry = ScreenRegistry::load($root . '/tests/fixtures/screens/screens.json', $root . '/tests/fixtures/screens');

        same('/assets/img/screens/uk/both.dark.webp', $registry->image('both', 'uk')['dark']['path']);
        check(str_starts_with($registry->image('both', 'uk')['dark']['src'], '/assets/img/screens/uk/both.dark.webp?v='), 'версія в src');
        same([4, 2], [$registry->image('both', 'uk')['dark']['width'], $registry->image('both', 'uk')['dark']['height']]);
        same(null, $registry->image('both', 'en')['dark'], 'є англійська світла, темної немає — англійська світла, не українська темна');
        same('/assets/img/screens/uk/only-uk.dark.webp', $registry->image('only-uk', 'en')['dark']['path'], 'англійською не знято — українська темна');
        same(['uk', 'en'], $registry->locales('both'), 'темні файли не рахуються окремою мовою');

        same('/a/b.dark.webp', App\Theme\DarkImage::path('/a/b.webp'));
        check(App\Theme\DarkImage::isDark('/a/b.dark.webp') && !App\Theme\DarkImage::isDark('/a/b.webp'), 'isDark');

        Locale::useConfig(null);
    },

    'мапа сайту: скріни сторінки кожною мовою — файл, який вона показує' => function () use ($config, $root) {
        Locale::useConfig($config());
        ScreenRegistry::use(ScreenRegistry::load($root . '/tests/fixtures/screens/screens.json', $root . '/tests/fixtures/screens'));
        $_ENV['APP_URL'] = 'https://g24.com.ua';

        $xml = (new App\Seo\SitemapBuilder(new App\Seo\ContentDates(sys_get_temp_dir() . '/sitemap-test-dates.json', '/dev/null')))->build();

        $block = function (string $loc) use ($xml): string {
            preg_match('#<url>\s*<loc>' . preg_quote($loc, '#') . '</loc>.*?</url>#s', $xml, $m);
            check(isset($m[0]), "у мапі немає {$loc}");

            return $m[0];
        };
        $images = function (string $loc) use ($block): array {
            preg_match_all('#<image:loc>([^<]+)</image:loc>#', $block($loc), $m);

            return $m[1];
        };

        same(['https://g24.com.ua/assets/img/screens/en/both.webp', 'https://g24.com.ua/assets/img/screens/uk/only-uk.webp'], $images('https://g24.com.ua/en'));
        same(['https://g24.com.ua/assets/img/screens/uk/both.webp', 'https://g24.com.ua/assets/img/screens/uk/only-uk.webp'], $images('https://g24.com.ua/'));
        check(str_contains($block('https://g24.com.ua/en'), 'hreflang="ru"'), 'перекладена сторінка — з hreflang');
        same(['https://g24.com.ua/assets/img/screens/uk/only-uk.webp'], $images('https://g24.com.ua/pricing'), 'неперекладена — лише українська адреса');

        ScreenRegistry::use(null);
        Locale::useConfig(null);
    },
];
