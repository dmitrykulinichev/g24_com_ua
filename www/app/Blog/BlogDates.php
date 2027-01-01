<?php

namespace App\Blog;

use App\Seo\ContentDates;

/**
 * Коли справді змінилась стаття — окремо кожною мовою (storage/seo/blog-dates.json).
 *   updated — заголовок, анонс, текст чи обкладинка цієї мови: dateModified на сторінці;
 *   lastmod — updated або поява/зникнення іншої мови статті (змінились hreflang-пари): карта сайту.
 * Відбиток — з фіду суперпарку, а не з локальних файлів: збій завантаження картинки чи повторна синхронізація дату
 * не зсувають. Теги, рубрика й темні версії скрінів — не зміна статті.
 */
final class BlogDates
{
    private ContentDates $dates;

    public function __construct(?ContentDates $dates = null)
    {
        $root = BlogStore::root();
        $this->dates = $dates ?? new ContentDates("{$root}/storage/seo/blog-dates.json", "{$root}/content/seo-dates-seed.json");
    }

    /**
     * @param array $version заголовок, анонс, текст, обкладинка цієї мови
     * @param list<string> $locales усі мови статті
     * @return array{updated: string, lastmod: string}
     */
    public function of(string $slug, string $locale, array $version, array $locales, string $publishedAt): array
    {
        $key = "/blog/{$slug}";
        sort($locales);
        // Правили до публікації (стаття за розкладом) — дата не раніша за публікацію
        $updated = max($publishedAt, $this->dates->of("{$key}:{$locale}", self::fingerprint($version)));
        $paired = $this->dates->of("{$key}:locales", implode(',', $locales));

        return ['updated' => $updated, 'lastmod' => max($updated, $paired)];
    }

    public function save(): bool
    {
        return $this->dates->save();
    }

    private static function fingerprint(array $version): string
    {
        $content = preg_replace('/\s+"dark:[^"]*"\)/', ')', (string) ($version['content'] ?? '')) ?? '';
        $content = trim(preg_replace('/[ \t]*\R/u', "\n", $content) ?? $content);

        return json_encode([
            trim((string) ($version['title'] ?? '')), trim((string) ($version['excerpt'] ?? '')), $content, $version['cover_image'] ?? null,
        ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }
}
