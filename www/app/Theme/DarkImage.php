<?php

namespace App\Theme;

/**
 * Темна версія картинки для темної теми — файл поруч зі світлим, з «.dark» перед розширенням:
 * /assets/img/screens/uk/app-home.webp → /assets/img/screens/uk/app-home.dark.webp.
 * Темна версія не обов'язкова: немає файлу — в обох темах показується світла (views/partials/screen).
 */
final class DarkImage
{
    public const SUFFIX = '.dark';

    /** Шлях темної версії: «/a/b.webp» → «/a/b.dark.webp». */
    public static function path(string $path): string
    {
        return preg_replace('/(\.[a-z0-9]+)$/i', self::SUFFIX . '$1', $path, 1);
    }

    /** Файл сам є темною версією іншого («….dark.webp»). */
    public static function isDark(string $path): bool
    {
        return (bool) preg_match('/' . preg_quote(self::SUFFIX, '/') . '\.[a-z0-9]+$/i', $path);
    }

    /**
     * Темна версія світлої картинки, якщо файл є: src з версією (перезняли — браузер бере новий), розміри з файлу.
     * @param string $path шлях світлої картинки від кореня сайту
     * @param string $root корінь сайту на диску
     * @return array{src: string, path: string, width: ?int, height: ?int}|null
     */
    public static function find(string $path, string $root): ?array
    {
        $darkPath = self::path($path);
        $file = $root . $darkPath;
        if (!is_file($file)) {
            return null;
        }
        [$width, $height] = @getimagesize($file) ?: [null, null];

        return ['src' => $darkPath . '?v=' . filemtime($file), 'path' => $darkPath, 'width' => $width, 'height' => $height];
    }
}
