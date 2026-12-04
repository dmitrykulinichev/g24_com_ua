<?php

namespace App\Seo;

/**
 * Адреси, закриті від пошукових систем (noindex). Джерело — суперпарк («SEO: закриті від пошуку»): список
 * забирає синхронізація блогу (BlogSyncController) і кладе в content/seo-noindex.json. Сторінка зі списку
 * отримує <meta name="robots" content="noindex, follow"> (views/layout) і не потрапляє в карту сайту.
 * Файлу немає або він битий — нічого не закрито (сайт працює як раніше).
 */
final class NoindexList
{
    private static ?array $paths = null;

    public static function file(): string
    {
        return dirname(__DIR__, 2) . '/content/seo-noindex.json';
    }

    /** Записати новий список (лише шляхи-рядки). Порожній список — теж валідний: «закритих немає». */
    public static function save(array $paths): bool
    {
        $clean = array_values(array_unique(array_filter(array_map(
            fn ($p) => is_string($p) ? self::normalize($p) : null,
            $paths
        ))));
        self::$paths = $clean;

        return file_put_contents(self::file(), json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n") !== false;
    }

    public static function has(string $pathOrUrl): bool
    {
        if (self::$paths === null) {
            $data = is_file(self::file()) ? json_decode((string) file_get_contents(self::file()), true) : [];
            self::$paths = is_array($data) ? $data : [];
        }

        return in_array(self::normalize($pathOrUrl), self::$paths, true);
    }

    public static function normalize(string $pathOrUrl): string
    {
        $path = parse_url(trim($pathOrUrl), PHP_URL_PATH) ?? '';

        return '/' . trim(preg_replace('#/+#', '/', $path), '/');
    }

    /** Для тестів. */
    public static function reset(): void
    {
        self::$paths = null;
    }
}
