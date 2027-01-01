<?php

namespace App\Seo;

/** Запис файлу цілком: через тимчасовий поруч і перейменування — читач бачить або старий вміст, або новий. */
final class AtomicFile
{
    public static function put(string $path, string $content): bool
    {
        $tmp = $path . '.' . bin2hex(random_bytes(4)) . '.tmp';
        if (@file_put_contents($tmp, $content) === strlen($content) && @rename($tmp, $path)) {
            return true;
        }
        @unlink($tmp);

        // У теці не можна створювати файли, але сам файл доступний на запис
        return @file_put_contents($path, $content, LOCK_EX) === strlen($content);
    }
}
