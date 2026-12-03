<?php

namespace App\Blog;

/**
 * Картинки в тексті статті — для швидкості (PageSpeed: LCP, CLS):
 *   - width/height з самого файлу, щоб сторінка не стрибала під час завантаження;
 *   - перша картинка — fetchpriority="high" (найчастіше це найбільший елемент екрана), решта — loading="lazy";
 *   - є поруч файл .webp (той самий шлях, інше розширення) — віддаємо його; немає — оригінал.
 * Лише локальні файли /assets/…; зовнішні адреси не чіпаємо. Безпечно для екранованого markdown блогу:
 * працює з тегами <img>, які згенерував Parsedown, і додає тільки атрибути з числами/власними шляхами.
 */
final class BlogImages
{
    public static function enhance(string $html, ?string $root = null): string
    {
        $root ??= BlogStore::root();
        $first = true;

        return preg_replace_callback('/<img\b([^>]*)>/i', function (array $m) use ($root, &$first) {
            $attrs = rtrim(preg_replace('/\s*\/\s*$/', '', $m[1]));  // Parsedown пише <img … />
            if (!preg_match('/\ssrc="(\/assets\/[^"?#]+)"/', $attrs, $src)) {
                return $m[0];
            }
            $path = $src[1];
            $file = $root . $path;

            $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $path);
            if ($webp !== $path && is_file($root . $webp)) {
                $attrs = str_replace('src="' . $path . '"', 'src="' . $webp . '"', $attrs);
                $file = $root . $webp;
            }

            if (!preg_match('/\swidth=/', $attrs) && is_file($file) && ($size = @getimagesize($file))) {
                $attrs .= ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
            }

            $attrs .= $first ? ' fetchpriority="high" decoding="async"' : ' loading="lazy" decoding="async"';
            $first = false;

            return '<img' . $attrs . '>';
        }, $html) ?? $html;
    }
}
