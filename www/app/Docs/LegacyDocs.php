<?php

namespace App\Docs;

/**
 * Стара документація парку (content/docs2, 55 сторінок травня 2026) після переїзду на посібник персоналу
 * (help.g24.com.ua, content/help; workspace/tasks/2026-12-25-docs-staff-cabinet).
 *
 * Файли старої документації не видалено: вона відкривається за прихованою адресою /docs-archive (noindex, без мапи
 * сайту й посилань) — для власника. Публічні /docs і /docs/<slug> — назавжди (301) на найближчу сторінку посібника
 * за темою (MAP), решта — на вхідну «Кабінет за 5 хвилин». Та сама відповідність переносить перелінковку блогу
 * (content/seo-related.json, ключі «/docs/…») на сторінки посібника — без зміни файлу.
 */
final class LegacyDocs
{
    /** Адреса прихованого архіву старої документації. */
    public const ARCHIVE = '/docs-archive';

    /** Сторінка посібника для сторінок старої документації, яких немає в MAP. */
    private const FALLBACK = 'overview';

    /** Стара сторінка (slug; вкладка «сторінка--вкладка» — за сторінкою, якщо не вказана окремо) → сторінка посібника. */
    private const MAP = [
        'dashboard' => 'overview', 'park-statistics' => 'overview',
        'driver-schedule' => 'schedule',
        'drivers' => 'drivers', 'driver-deposits' => 'drivers',
        'vehicles' => 'vehicles', 'assignments' => 'vehicles', 'vehicle-unavailabilities' => 'vehicles', 'documents' => 'vehicles',
        'vehicle-maintenance' => 'maintenance', 'fleet-settings' => 'maintenance', 'reports--maintenance' => 'maintenance',
        'reports' => 'earnings', 'transactions' => 'earnings', 'bonuses-penalties' => 'earnings', 'driver-debt-plans' => 'earnings',
        'driver-earnings-new' => 'earnings', 'vehicle-earnings' => 'earnings',
        'issue-reports' => 'records', 'manual-trips' => 'records', 'driver-expenses' => 'records', 'tasks' => 'records',
        'profile' => 'start', 'settings' => 'start', 'park-users' => 'start',
        'orders' => 'uklon', 'uklon-vehicles' => 'uklon', 'uklon-drivers' => 'uklon', 'uklon-reports' => 'uklon',
        'uklon-branding' => 'uklon', 'uklon-logs' => 'uklon', 'uklon-settings' => 'uklon',
    ];

    /** Сторінка посібника для старого slug: «reports--operational» → «earnings»; невідомий — вхідна. */
    public static function helpSlug(string $oldSlug): string
    {
        $slug = preg_replace('/\.md$/', '', $oldSlug);
        if (isset(self::MAP[$slug])) {
            return self::MAP[$slug];
        }
        $page = explode('--', $slug)[0];

        return self::MAP[$page] ?? self::FALLBACK;
    }

    /** Шлях посібника для шляху старої документації: «/docs/drivers» → «/help/drivers», «/docs» → «/help/overview». */
    public static function helpPath(string $oldPath): string
    {
        $slug = trim(substr($oldPath, strlen('/docs')), '/');

        return DocsStore::help()->pagePath($slug === '' ? self::FALLBACK : self::helpSlug($slug));
    }
}
