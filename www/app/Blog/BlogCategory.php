<?php

namespace App\Blog;

/**
 * Рубрика статті блогу (поле `category` статті в суперпарку, приходить синхронізацією в menu.json).
 * Кожна рубрика має свою сторінку /blog/<рубрика> зі своїм заголовком і описом (lang: blog.categories.<рубрика>).
 * Стаття без рубрики (старі записи) — «Оновлення Garage24».
 */
final class BlogCategory
{
    public const UPDATES = 'updates';
    public const GUIDES = 'guides';
    public const NEWS = 'news';

    /** Порядок у перемикачі на /blog: спершу загальні матеріали, оновлення програми — останні. */
    public const ALL = [self::GUIDES, self::NEWS, self::UPDATES];

    public const DEFAULT = self::UPDATES;

    public static function of(array $post): string
    {
        $category = $post['category'] ?? null;

        return in_array($category, self::ALL, true) ? $category : self::DEFAULT;
    }

    public static function exists(string $category): bool
    {
        return in_array($category, self::ALL, true);
    }
}
