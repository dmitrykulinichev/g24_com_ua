<?php

namespace App\Blog;

/**
 * Текст статті блогу для сторінки /blog/{slug} і карток списку (views/blog):
 *   - заголовок — перший h1 тексту, виймається з потоку тексту в шапку сторінки;
 *   - зміст — розділи h2 з якорями section-N (бічна колонка зі змістом);
 *   - час читання — за markdown, ~200 слів за хвилину.
 */
final class BlogArticle
{
    private const WORDS_PER_MINUTE = 200;

    /**
     * @param string $html готовий HTML статті (MarkdownService::render + BlogImages::enhance)
     * @param string $fallbackTitle заголовок, якщо в тексті немає h1 (meta title)
     * @return array{html: string, title: string, toc: list<array{id: string, title: string}>}
     */
    public static function outline(string $html, string $fallbackTitle = ''): array
    {
        $title = $fallbackTitle;
        $html = preg_replace_callback('/<h1\b[^>]*>(.*?)<\/h1>/is', function (array $m) use (&$title) {
            $title = self::plain($m[1]);
            return '';
        }, $html, 1);

        $toc = [];
        $html = preg_replace_callback('/<h2>(.*?)<\/h2>/is', function (array $m) use (&$toc) {
            $id = 'section-' . (count($toc) + 1);
            $toc[] = ['id' => $id, 'title' => self::plain($m[1])];
            return '<h2 id="' . $id . '">' . $m[1] . '</h2>';
        }, $html);

        return ['html' => $html, 'title' => $title, 'toc' => $toc];
    }

    /** Час читання, хв (щонайменше 1); розмітку markdown (картинки, адреси посилань, символи) не рахуємо. */
    public static function readingMinutes(string $markdown): int
    {
        $text = preg_replace(['/!\[[^\]]*\]\([^)]*\)/u', '/\]\([^)]*\)/u', '/[#*_>`|\[\]-]+/u'], ' ', $markdown);
        $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words) / self::WORDS_PER_MINUTE));
    }

    private static function plain(string $html): string
    {
        return html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Обкладинка над текстом: лише якщо в самому тексті картинок немає, інакше той самий скрін стояв би двічі.
     * @return ?array{src: string, width: ?int, height: ?int}
     */
    public static function cover(?string $image, string $html): ?array
    {
        if (!$image || stripos($html, '<img') !== false) {
            return null;
        }
        [$width, $height] = str_starts_with($image, '/') ? (@getimagesize(BlogStore::root() . $image) ?: [null, null]) : [null, null];

        return ['src' => $image, 'width' => $width, 'height' => $height];
    }
}
