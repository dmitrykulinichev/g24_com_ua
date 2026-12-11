{{--
    Google Analytics 4 (gtag.js) зі згодою на cookie (Consent Mode v2).
    - Вибір відвідувача — localStorage 'cookie_consent' = granted | denied (банер partials/cookie-consent). Його
      застосовуємо тут, ДО config: хто вже погодився, з першого запиту рахується повністю; хто ні або ще не вирішив —
      аналітика без cookie (Google лише моделює такі візити).
    - Реклами на сайті немає: ad_* завжди denied, згода — лише на аналітику.
    - Події продукту — лише через window.g24Track(назва, параметри): gtag('event', …). dataLayer.push({event: …}) — формат
      Google Tag Manager, gtag.js його не надсилає.
--}}
@php
    $googleAnalyticsId = $_ENV['GOOGLE_ANALYTICS_ID'] ?? null;
@endphp

@if($googleAnalyticsId)
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}

    (function () {
        var choice = null;
        try {
            choice = localStorage.getItem('cookie_consent');
            // Старий банер мав лише «Зрозуміло» — це була згода
            if (!choice && localStorage.getItem('cookie_accepted') === 'true') choice = 'granted';
        } catch (e) {}
        gtag('consent', 'default', {
            'ad_storage': 'denied',
            'ad_user_data': 'denied',
            'ad_personalization': 'denied',
            'analytics_storage': choice === 'granted' ? 'granted' : 'denied'
        });
    })();

    window.g24Track = function (name, params) {
        gtag('event', name, params || {});
    };
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleAnalyticsId }}"></script>

<script>
    gtag('js', new Date());
    gtag('config', '{{ $googleAnalyticsId }}');

    // Перехід у магазин застосунків (Google Play, App Store) — з будь-якої сторінки й кнопки
    document.addEventListener('click', function (e) {
        var link = e.target.closest && e.target.closest('a[href]');
        if (!link) return;
        var store = /play\.google\.com\/store/.test(link.href) ? 'google_play'
            : /apps\.apple\.com/.test(link.href) ? 'app_store' : null;
        if (store) window.g24Track('app_store_click', { store: store, link_url: link.href });
    });
</script>
@else
<script>window.g24Track = function () {};</script>
@endif
