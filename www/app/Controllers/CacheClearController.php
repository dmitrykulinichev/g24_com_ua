<?php

namespace App\Controllers;

/**
 * Після заливки по FTP: скинути кеш PHP-коду (OPcache) і скомпільовані шаблони Blade (storage/cache/*.php).
 * FTP лишає файлам стару дату зміни — сервер вважає їх незміненими й далі виконує стару версію (app/I18n/README.md, «Деплой»).
 * Секрет — частина шляху (CACHE_CLEAR_KEY), як у BlogSyncController; дані кешу (*.json) не чіпає.
 */
class CacheClearController
{
    public function clear($token = null)
    {
        header('Content-Type: application/json');
        $expectedKey = $_ENV['CACHE_CLEAR_KEY'] ?? null;
        if (!$expectedKey || !hash_equals($expectedKey, $token ?? '')) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            return;
        }

        $views = 0;
        foreach (glob(__DIR__ . '/../../storage/cache/*.php') ?: [] as $file) {
            if (@unlink($file)) {
                $views++;
            }
        }
        $opcache = function_exists('opcache_reset') ? opcache_reset() : null;

        echo json_encode(['compiled_views_removed' => $views, 'opcache_reset' => $opcache], JSON_UNESCAPED_UNICODE);
    }
}
