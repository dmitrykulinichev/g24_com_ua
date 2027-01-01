<?php

namespace App\Seo;

/**
 * Справжня дата зміни сторінки для карти сайту (lastmod) за відбитком її тексту, а не за часом файлу: час файлу
 * скидається при викладці через FTP чи git clone, а «сьогодні» для всіх сторінок Google швидко вчиться ігнорувати
 * (огляд Search Console, 17.12.2026).
 *
 * storage/seo/content-dates.json: ключ → {hash, date}. Текст змінився — дата сьогоднішня; ні — лишається.
 * Нова сторінка бере дату з content/seo-dates-seed.json (остання зміна в git на момент запуску), інакше — сьогодні.
 * Файл не пишеться (немає прав) — працює з тим, що прочитав, і дає ті самі дати до наступної спроби.
 */
final class ContentDates
{
    private ?array $dates = null;
    private ?array $seed = null;
    private bool $dirty = false;

    /** @param ?string $today «сьогодні» (Y-m-d) — для тестів */
    public function __construct(private ?string $file = null, private ?string $seedFile = null, private ?string $today = null)
    {
        $this->today ??= date('Y-m-d');
        $root = dirname(__DIR__, 2);
        $this->file ??= $root . '/storage/seo/content-dates.json';
        $this->seedFile ??= $root . '/content/seo-dates-seed.json';
    }

    /** Дата (Y-m-d) останньої зміни тексту $content під ключем $key (напр. «docs/vehicles:uk»). */
    public function of(string $key, string $content): string
    {
        $this->dates ??= self::read($this->file);
        $hash = sha1($content);
        $known = $this->dates[$key] ?? null;
        if (($known['hash'] ?? null) === $hash && !empty($known['date'])) {
            return $known['date'];
        }
        $this->seed ??= self::read($this->seedFile);
        $date = $known === null && !empty($this->seed[$key]) ? $this->seed[$key] : $this->today;
        $this->dates[$key] = ['hash' => $hash, 'date' => $date];
        $this->dirty = true;

        return $date;
    }

    /** Зберегти нові відбитки (після побудови карти сайту, синхронізації). false — файл не записався. */
    public function save(): bool
    {
        if (!$this->dirty) {
            return true;
        }
        @mkdir(dirname($this->file), 0775, true);
        ksort($this->dates);
        $saved = AtomicFile::put($this->file, json_encode($this->dates, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
        $this->dirty = !$saved;

        return $saved;
    }

    private static function read(string $file): array
    {
        $data = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;

        return is_array($data) ? $data : [];
    }
}
