<?php

use App\Docs\LegacyDocs;
use App\I18n\Locale;
use App\I18n\LocaleConfig;
use App\SectionSite\SectionSites;

/** САЙТ ПЕРСОНАЛУ — посібник персоналу на help.g24.com.ua (app/SectionSite) і стара документація (App\Docs\LegacyDocs). */

$setup = function () {
    Locale::useConfig(LocaleConfig::load([
        'default' => 'uk',
        'locales' => [
            'uk' => ['name' => 'Українська', 'short' => 'UA', 'hreflang' => 'uk', 'og' => 'uk_UA'],
            'en' => ['name' => 'English', 'short' => 'EN', 'hreflang' => 'en', 'og' => 'en_US'],
            'ru' => ['name' => 'Русский', 'short' => 'RU', 'hreflang' => 'ru', 'og' => 'ru_RU'],
        ],
        'public' => ['uk', 'en', 'ru'],
        'localized_paths' => ['/'],
        'preview' => false,
    ]));
    $_ENV['APP_URL'] = 'https://g24.com.ua';
    unset($_ENV['DRIVER_HOST'], $_ENV['HELP_HOST']);
};

return [
    'розділ запиту — за доменом: help., driver. чи основний сайт' => function () use ($setup) {
        $setup();
        same('help', SectionSites::current('help.g24.com.ua')?->name);
        same('help', SectionSites::current('Help.G24.com.ua:443')?->name, 'з портом і регістром');
        same('driver', SectionSites::current('driver.g24.com.ua')?->name);
        same(null, SectionSites::current('g24.com.ua'), 'основний сайт');
        same(null, SectionSites::current('localhost:8001'), 'локально');
    },

    'адреси help. — всередині розділу /help, інше — 404 посібника' => function () use ($setup) {
        $setup();
        $help = SectionSites::help();
        same('/help', $help->internalUri('/'));
        same('/help/schedule', $help->internalUri('/schedule'));
        same('/en/help/schedule?x=1', $help->internalUri('/en/schedule?x=1'));
        same('/help/pricing', $help->internalUri('/pricing'), 'сторінка SaaS — 404 посібника');
        same('/api/help/search?q=a', $help->internalUri('/api/help/search?q=a'), 'пошук — напряму');
        same('/sitemap-help.xml', $help->internalUri('/sitemap-help.xml'), 'мапа — напряму');
        same('/schedule', $help->link('/help/schedule', ''));
        same('https://g24.com.ua/pricing', $help->link('/pricing', ''), 'ліди — на основний сайт');
    },

    'g24.com.ua/help… — 301 на help.; driver. не змінився' => function () use ($setup) {
        $setup();
        same('https://help.g24.com.ua/schedule', SectionSites::help()->redirectFromMain('/help/schedule', 'g24.com.ua'));
        same('https://help.g24.com.ua/en', SectionSites::help()->redirectFromMain('/en/help', 'www.g24.com.ua'));
        same(null, SectionSites::help()->redirectFromMain('/helpdesk', 'g24.com.ua'), 'схожий початок адреси');
        same(null, SectionSites::help()->redirectFromMain('/help/schedule', 'localhost:8001'), 'локально');
        same('https://driver.g24.com.ua/shift', SectionSites::driver()->redirectFromMain('/driver/shift', 'g24.com.ua'));
    },

    'мапи сайту: сторінка посібника — лише в мапі свого домену' => function () use ($setup) {
        $setup();
        same('help', SectionSites::forUrl('https://g24.com.ua/en/help/schedule')?->name);
        same('driver', SectionSites::forUrl('https://g24.com.ua/driver/shift')?->name);
        same(null, SectionSites::forUrl('https://g24.com.ua/pricing'));
        same(null, SectionSites::forUrl('https://g24.com.ua/docs-archive/drivers'), 'архів — ні в якій мапі розділу');
        same('https://help.g24.com.ua/en/schedule', SectionSites::help()->sitemapUrl('https://g24.com.ua/en/help/schedule'));
    },

    'сторінка посібника персоналу — або лише українською (нова, до погодження), або всіма мовами разом; меню теж' => function () use ($setup) {
        $setup();
        $store = \App\Docs\DocsStore::help();
        $translated = 0;
        foreach ($store->slugs() as $slug) {
            $locales = $store->pageLocales($slug);
            check(in_array($locales, [['uk'], ['uk', 'en', 'ru']], true), "сторінка {$slug}: " . implode(',', $locales));
            $translated += $locales === ['uk', 'en', 'ru'] ? 1 : 0;
        }
        check($translated >= 9, 'перекладені сторінки зникли');
        foreach ($store->rawMenu() as $group) {
            foreach ($group['items'] as $item) {
                if ($store->pageLocales($item['slug']) === ['uk', 'en', 'ru']) {
                    check(!empty($item['i18n']['en']['title']) && !empty($item['i18n']['ru']['title']), "меню: {$item['slug']} без назви en/ru");
                }
            }
        }
    },

    'стара документація → найближча сторінка посібника' => function () use ($setup) {
        $setup();
        same('schedule', LegacyDocs::helpSlug('driver-schedule'));
        same('earnings', LegacyDocs::helpSlug('reports--operational'), 'вкладка — за сторінкою');
        same('maintenance', LegacyDocs::helpSlug('reports--maintenance'), 'вкладка зі своєю відповідністю');
        same('uklon', LegacyDocs::helpSlug('uklon-settings.md'), 'стара адреса з .md');
        same('overview', LegacyDocs::helpSlug('telegram-logs'), 'нема відповідності — вхідна');
        same('/help/drivers', LegacyDocs::helpPath('/docs/drivers'));
        same('/help/overview', LegacyDocs::helpPath('/docs'));
        same('/docs-archive', \App\Docs\DocsStore::docs()->basePath(), 'архів старої документації');
    },
];
