<!DOCTYPE html>
<html lang="{{ \App\I18n\Locale::config()->meta(locale(), 'hreflang') }}">
<head>
    @include('partials.analytics')

    <meta charset="UTF-8">
    @php
        // Темна тема — на всіх сторінках основного сайту; посібники на своїх доменах (app/SectionSite) і стара
        // документація (@section('no-theme')) поки лише світлі. Перемикач — у шапці (partials/theme-toggle).
        $themeable = !\App\SectionSite\SectionSites::current() && !$__env->hasSection('no-theme');
        // Сторінки зі своїми dark:-класами (блог) — @section('theme-manual'); решта темніє автоматично
        // (обгортка .theme-auto: app.css, розділ «Темна тема: автоматичні відповідники»)
        $themeAuto = $themeable && !$__env->hasSection('theme-manual');
    @endphp
    @if ($themeable)
    {{-- Вибір відвідувача (localStorage g24-theme) або тема системи; клас ставимо до першого малювання, щоб сторінка
         не блимала світлою --}}
    <meta name="color-scheme" content="light dark">
    <script>
        (function () {
            var saved = null;
            try { saved = localStorage.getItem('g24-theme'); } catch (e) {}
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (dark) document.documentElement.classList.add('dark');
        })();
    </script>
    @endif
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Meta Tags -->
    @php
        // Сторінка помилки (404 з будь-якого контролера): noindex, без canonical, мовних пар і og:url — це не сторінка сайту
        $isErrorPage = http_response_code() >= 400;
        if ($isErrorPage && !isset($meta['title'])) {
            $meta = ($meta ?? []) + ['title' => t('errors.404.title'), 'description' => t('errors.404.description')];
        }
        $pageTitle = $meta['title'] ?? t('meta.site_title');
        if (isset($meta['title'])) {
            $pageTitle .= ' | Garage24';
        }
        $pageDesc = $meta['description'] ?? t('meta.site_description');
        // Прев'ю в соцмережах і месенджерах — скрін кабінету мовою сторінки (content/screens.json)
        $pageImage = $meta['image'] ?? \App\Screens\ScreenRegistry::instance()->image('cabinet-dashboard')['path'];
        $baseUrl = \App\I18n\LocalizedUrl::base();
        // Canonical і альтернативи — адреса сторінки поточною та іншими відкритими мовами (app/I18n)
        $canonicalUrl = \App\I18n\LocalizedUrl::canonical();
        $alternateUrls = \App\I18n\LocalizedUrl::alternates();
        $defaultLocale = \App\I18n\Locale::config()->default();
        $pageImage = str_starts_with($pageImage, 'http') ? $pageImage : $baseUrl . $pageImage;
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    {{-- Закрита від пошуку сторінка: суперпарк → «SEO: закриті від пошуку» (app/Seo/NoindexList) або $meta['noindex'] --}}
    @if ($isErrorPage || !empty($meta['noindex']) || \App\Seo\NoindexList::has($_SERVER['REQUEST_URI'] ?? '/'))
    <meta name="robots" content="noindex, follow">
    @else
    {{-- Дозвіл показувати в Google велике прев'ю картинки (видача, Discover, Зображення) --}}
    <meta name="robots" content="max-image-preview:large">
    @endif
    @unless ($isErrorPage)
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @endunless
    <!-- Іконка сайту: вкладка браузера, видача Google (кратна 48 px), iOS, Android -->
    <link rel="icon" href="/favicon.ico" sizes="16x16 32x32 48x48">
    <link rel="icon" type="image/png" sizes="48x48" href="/assets/img/favicon-48.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    @if (!$isErrorPage && count($alternateUrls) > 1)
        @foreach ($alternateUrls as $altLocale => $altUrl)
    <link rel="alternate" hreflang="{{ \App\I18n\Locale::config()->meta($altLocale, 'hreflang') }}" href="{{ $altUrl }}">
        @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $alternateUrls[$defaultLocale] }}">
    @endif

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ \App\I18n\Locale::config()->meta(locale(), 'og') }}">
    @foreach (array_keys($alternateUrls) as $altLocale)
        @if ($altLocale !== locale())
    <meta property="og:locale:alternate" content="{{ \App\I18n\Locale::config()->meta($altLocale, 'og') }}">
        @endif
    @endforeach
    @unless ($isErrorPage)
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @endunless
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:image" content="{{ $pageImage }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="{{ $pageTitle }}">
    <meta property="twitter:description" content="{{ $pageDesc }}">
    <meta property="twitter:image" content="{{ $pageImage }}">

    <!-- Schema.org Organization -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Garage24",
      "url": "{{ $baseUrl }}",
      "logo": "{{ $baseUrl }}/assets/img/logo.jpg",
      "sameAs": []
    }
    </script>

    <!-- Мова сторінки для запитів до /api (app/I18n/LocaleResolver читає X-Locale): форми, пошук, модалки -->
    <script>
        window.LANDING_LOCALE = @json(locale());
        window.apiFetch = function (url, options) {
            options = options || {};
            options.headers = Object.assign({ 'X-Locale': window.LANDING_LOCALE }, options.headers || {});
            return fetch(url, options);
        };
    </script>

    <!-- Основні стилі (зкомпільовані Tailwind) — вбудовані в сторінку: без окремого запиту, що блокує показ (PageSpeed,
         П4). ~10 КБ у gzip; кешу статики на хостингу однаково немає. Файлу не прочитали — звичайне посилання. -->
    @php
        $cssFile = $_SERVER['DOCUMENT_ROOT'] . '/assets/css/style.css';
        $cssInline = @file_get_contents($cssFile);
        $cssVersion = @filemtime($cssFile) ?: '1';
    @endphp
    @if ($cssInline !== false && $cssInline !== '')
    <style>{!! $cssInline !!}</style>
    @else
    <link rel="stylesheet" href="/assets/css/style.css?v={{ $cssVersion }}">
    @endif

    {{-- Шрифт Inter — з власного сервера (assets/fonts), не з Google Fonts: без зайвого ланцюжка запитів до чужого
         домену (PageSpeed) і без збоїв завантаження в Googlebot. @font-face вбудовано в сторінку; display=swap — спершу
         системний шрифт, Inter підміняє, щойно завантажиться. Наперед вантажимо файл основної абетки сторінки. --}}
    <link rel="preload" as="font" type="font/woff2" crossorigin
          href="/assets/fonts/inter-{{ locale() === 'en' ? 'latin' : 'cyrillic' }}.woff2">
    <style>{!! @file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/assets/fonts/inter.css') ?: '' !!}</style>

    <!-- Підключення Alpine.js та плагінів -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.13.3/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <!-- Передача конфігурації з бекенду -->
    @if(isset($apiConfig) && $apiConfig)
    <script>
        window.landingConfig = {!! json_encode($apiConfig) !!};
    </script>
    @endif

    @stack('styles')
</head>
<body class="text-slate-800 antialiased bg-white dark:bg-slate-950 dark:text-slate-300" x-data="{ yearly: false }">
    {{-- САЙТ РОЗДІЛУ (app/SectionSite): на driver./help. — своя шапка й підвал (views/{driver,help}-site), без форми заявки --}}
    @php($sectionSite = \App\SectionSite\SectionSites::current())
    @include($sectionSite ? $sectionSite->name . '-site.header' : 'partials.header')

    <main @if ($themeAuto) class="theme-auto" @endif>
        @yield('content')
    </main>

    @include($sectionSite ? $sectionSite->name . '-site.footer' : 'partials.footer')

    <!-- Модальні вікна (підключаються глобально ОДИН РАЗ) -->
    @unless($sectionSite)
    @include('partials.modal-form')
    @endunless
    @include('partials.cookie-consent')

    <!-- Скрипти сторінок -->
    @stack('scripts')
</body>
</html>