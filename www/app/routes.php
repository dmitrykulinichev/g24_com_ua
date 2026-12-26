<?php

use Leaf\App;

// Головна сторінка
$app->get('/', 'App\Controllers\LandingController@index');

// Можливості
$app->get('/features', 'App\Controllers\FeaturesController@index');

// Кому підійде
$app->get('/target', 'App\Controllers\TargetController@index');

// Тарифи
$app->get('/pricing', 'App\Controllers\PricingController@index');

// Контакти
$app->get('/contacts', 'App\Controllers\ContactsController@index');

// Документація v2 → основний шлях /docs
// Стара документація парку: /docs, /docs/<slug> — 301 на посібник персоналу (help.g24.com.ua) чи водія
// (App\Docs\LegacyDocs); сама вона — за прихованою адресою /docs-archive (noindex, не в мапі сайту), для власника
$app->get('/docs', 'App\Controllers\LegacyDocsController@index');
$app->get('/docs/{slug}', 'App\Controllers\LegacyDocsController@show');
$app->get('/docs-archive', 'App\Controllers\Docs2Controller@index');
$app->get('/docs-archive/{slug}', 'App\Controllers\Docs2Controller@show');
$app->get('/api/docs/search', 'App\Controllers\SearchController@searchDocs2');

// Посібник водія — окремий розділ (content/driver)
$app->get('/driver', 'App\Controllers\DriverGuideController@index');
$app->get('/driver/{slug}', 'App\Controllers\DriverGuideController@show');
$app->get('/api/driver/search', 'App\Controllers\SearchController@searchDriver');

// Посібник персоналу (кабінет) — окремий розділ (content/help); згодом — домен help.g24.com.ua
$app->get('/help', 'App\Controllers\HelpGuideController@index');
$app->get('/help/{slug}', 'App\Controllers\HelpGuideController@show');
$app->get('/api/help/search', 'App\Controllers\SearchController@searchHelp');

// Документація v2 → старий шлях (постійне 301 на /docs — пошуковики переносять адресу)
$app->get('/docs2', function() { response()->redirect('/docs', 301); });
$app->get('/docs2/{slug}', function($slug) { response()->redirect('/docs/' . $slug, 301); });

// Блог
$app->get('/blog', 'App\Controllers\BlogController@index');
// Рубрики блогу (App\Blog\BlogCategory) — до /blog/{slug}, бо адреси однакової форми
foreach (\App\Blog\BlogCategory::ALL as $blogCategory) {
    $app->get("/blog/{$blogCategory}", fn () => (new \App\Controllers\BlogController())->index($blogCategory));
}
$app->get('/blog/{slug}', 'App\Controllers\BlogController@show');
$app->get('/api/blog/search', 'App\Controllers\SearchController@searchBlog');
// Синхронізація статей з СААС у локальний файловий кеш (див. workspace/plans/landing-blog-cms.md).
// Секрет — частина шляху (BLOG_SYNC_KEY), не query-параметр: довгий випадковий
// токен, який неможливо підібрати перебором. Той самий URL і для крону,
// і для ручного тестування — просто відкрити його дає звіт синхронізації.
$app->get('/api/blog/sync/{token}', 'App\Controllers\BlogSyncController@sync');

// Після заливки по FTP — скинути OPcache і скомпільовані шаблони (секрет у шляху, CACHE_CLEAR_KEY)
$app->get('/api/clear/{token}', 'App\Controllers\CacheClearController@clear');

// Sitemap
$app->get('/sitemap.xml', 'App\Controllers\SitemapController@index');
$app->get('/sitemap-driver.xml', 'App\Controllers\SitemapController@driver');  // САЙТ ВОДІЯ (app/DriverSite)
$app->get('/sitemap-help.xml', 'App\Controllers\SitemapController@help');  // САЙТ ПЕРСОНАЛУ (app/SectionSite)
$app->get('/api/sitemap/generate', 'App\Controllers\SitemapController@generate');

// API для статичних сторінок (модалки)
$app->get('/api/page/{slug}', 'App\Controllers\PageController@apiShow');

// Статичні сторінки документів (SEO-friendly)
$app->get('/privacy', 'App\Controllers\PageController@showPrivacy');
$app->get('/terms', 'App\Controllers\PageController@showTerms');
$app->get('/offer', 'App\Controllers\PageController@showOffer');
$app->get('/taxi/privacy', 'App\Controllers\PageController@showTaxiPrivacy');
$app->get('/taxi/delete-account', 'App\Controllers\PageController@showTaxiDeleteAccount');
$app->get('/taxi/terms', 'App\Controllers\PageController@showTaxiTerms');
$app->get('/taxi/feedback', 'App\Controllers\PageController@showTaxiFeedback');

// Обробка заявки (Lead)
$app->post('/api/lead', 'App\Controllers\LeadController@submit');

// Реєстрація нового парку (Proxy to SPA API)
$app->get('/api/config', 'App\Controllers\RegistrationController@getConfig');
$app->post('/api/register', 'App\Controllers\RegistrationController@register');
$app->post('/api/resend', 'App\Controllers\RegistrationController@resend');
$app->post('/api/check-status', 'App\Controllers\RegistrationController@checkStatus');
$app->post('/api/abandoned', 'App\Controllers\RegistrationController@abandoned');
