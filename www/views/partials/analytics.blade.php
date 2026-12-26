{{--
    Google Analytics 4 (gtag.js). Банер partials/cookie-consent лише попереджає про cookie.
    - Події продукту — лише через window.g24Track(назва, параметри): gtag('event', …). dataLayer.push({event: …}) — формат
      Google Tag Manager, gtag.js його не надсилає.
--}}
@php
    // САЙТ РОЗДІЛУ (app/SectionSite): на driver./help. — свій ідентифікатор, якщо задано; інакше — основного сайту
    $googleAnalyticsId = \App\SectionSite\SectionSites::current()?->analyticsId() ?? ($_ENV['GOOGLE_ANALYTICS_ID'] ?? null);
@endphp

@if($googleAnalyticsId)
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}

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
