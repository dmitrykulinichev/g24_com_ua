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

    /** Пункт «Усі» в перемикачі рубрик — не рубрика, але має свій вигляд (style). */
    public const ALL_ITEM = 'all';

    /**
     * Вигляд рубрики в блозі (views/blog): іконка (partials/icon), мітка (badge), колір іконки у вкладці (dot), лінія
     * активної вкладки (bar), градієнт заглушки замість обкладинки (cover). Класи Tailwind повністю тут — Tailwind
     * сканує app/Blog (tailwind.config.js).
     */
    private const STYLES = [
        self::ALL_ITEM => ['icon' => 'squares', 'cover' => 'from-slate-700 to-slate-900', 'dot' => 'text-slate-500 dark:text-slate-400', 'bar' => 'bg-slate-900 dark:bg-white',
            'badge' => 'bg-slate-100 text-slate-700 ring-slate-600/20 dark:bg-slate-800 dark:text-slate-300 dark:ring-slate-700'],
        self::GUIDES => ['icon' => 'light-bulb', 'cover' => 'from-emerald-400 to-teal-600', 'dot' => 'text-emerald-500', 'bar' => 'bg-emerald-500',
            'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20'],
        self::NEWS => ['icon' => 'newspaper', 'cover' => 'from-amber-400 to-orange-500', 'dot' => 'text-amber-500', 'bar' => 'bg-amber-500',
            'badge' => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20'],
        self::UPDATES => ['icon' => 'sparkles', 'cover' => 'from-blue-500 to-indigo-600', 'dot' => 'text-blue-500', 'bar' => 'bg-primary',
            'badge' => 'bg-blue-50 text-blue-700 ring-blue-600/20 dark:bg-blue-500/10 dark:text-blue-300 dark:ring-blue-400/20'],
    ];

    /** @return array{icon: string, cover: string, dot: string, bar: string, badge: string} */
    public static function style(string $category): array
    {
        return self::STYLES[$category] ?? self::STYLES[self::DEFAULT];
    }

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
