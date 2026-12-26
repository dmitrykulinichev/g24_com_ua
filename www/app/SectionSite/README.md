# Сайти розділів — посібники на своїх доменах

Два розділи лендінгу живуть на своїх доменах, з тієї самої теки сайту й того самого коду:

| Розділ | Домен | Шлях на основному сайті | Вміст | Шапка й підвал | Ліди |
|---|---|---|---|---|---|
| Посібник водія | `driver.g24.com.ua` (`DRIVER_HOST`) | `/driver` | `content/driver` | `views/driver-site` | ні — водієві SaaS-сайт не показуємо |
| Посібник персоналу | `help.g24.com.ua` (`HELP_HOST`) | `/help` | `content/help` | `views/help-site` | так — кнопка «Спробувати безкоштовно», посилання на сайт |

## Як це працює

- **Хостинг:** субдомен дивиться в ту саму теку, що й `g24.com.ua` — символьне посилання (`driver -> www`, `help -> www`).
- **Сайт обирається за доменом запиту:** `SectionSites::current()`; `null` — основний сайт.
- **Адреси:** на домені розділу — без префікса (`/schedule`), всередині — звичайні адреси розділу (`/help/schedule`):
  контролер, вміст і пошук розділу ті самі. Будь-яка сторінка SaaS-сайту на домені розділу — 404 розділу.
- **Переїзд:** `g24.com.ua/<розділ>…` → 301 на домен розділу. Локально (`localhost`) нічого не переадресовується.
- **Мапи сайту окремі** (кожна — своя властивість у Search Console): `sitemap.xml` (основний сайт без посібників),
  `sitemap-driver.xml`, `sitemap-help.xml`; генерує `/api/sitemap/generate`; `robots.txt` — усі три.

## Код

| Що | Де |
|---|---|
| Логіка розділу на домені (адреси, посилання, 301, мапа) | `SectionSite.php` |
| Перелік розділів і поточний | `SectionSites.php` |
| Сайт водія — коротке ім'я для старого коду й тестів | `app/DriverSite/DriverSite.php` |
| Стара документація: архів `/docs-archive` (noindex) і 301 `/docs/*` на посібник | `app/Docs/LegacyDocs.php`, `app/Controllers/LegacyDocsController.php` |
| Тести | `tests/DriverSiteTest.php`, `tests/HelpSiteTest.php` |

## Де лендінг викликає (позначено «САЙТ РОЗДІЛУ»)

`index.php` (`handleRequest`), `app/I18n/LocalizedUrl.php` (`to`, `base`), `views/layout.blade.php` (шапка й підвал
розділу), `views/errors/404.blade.php`, `views/docs2/page.blade.php` (пошук у шапці), `app/Controllers/Docs2Controller.php`
(посилання в текстах, переадресація переїхалих сторінок), `app/Controllers/SitemapController.php` (мапи),
`app/Seo/RelatedLinks.php` (блог → посібник персоналу), меню й підвал основного сайту («Документація» → help.).

## Новий розділ на своєму домені

Рядок у `SectionSites::all()`, теки `views/<name>-site` (header, footer) і `content/<name>`, маршрути розділу, рядок
у `robots.txt`; на хостингу — субдомен і символьне посилання.

## Перевірити локально

```
curl -H "Host: help.g24.com.ua" http://localhost:8001/schedule
```
