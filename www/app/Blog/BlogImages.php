<?php

namespace App\Blog;

/**
 * Картинки в тексті статті — для швидкості (PageSpeed: LCP, CLS):
 *   - width/height з самого файлу, щоб сторінка не стрибала під час завантаження;
 *   - перша картинка — fetchpriority="high" (найчастіше це найбільший елемент екрана), решта — loading="lazy";
 *   - є поруч файл .webp (той самий шлях, інше розширення) — віддаємо його; немає — оригінал.
 *   - є ще й «<ім'я>-800.webp» — srcset: телефону вужча копія (PageSpeed «Improve image delivery»).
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

            $size = is_file($file) ? @getimagesize($file) : false;
            if (!preg_match('/\swidth=/', $attrs) && $size) {
                $attrs .= ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
            }

            // Поруч є вужча копія «<ім'я>-800.webp» — телефону віддаємо її (srcset), широкий оригінал лише великим екранам
            $small = preg_replace('/\.webp$/i', '-800.webp', substr($file, strlen($root)));
            if ($size && $size[0] > 800 && str_ends_with($file, '.webp') && is_file($root . $small) && !preg_match('/\ssrcset=/', $attrs)) {
                $attrs .= ' srcset="' . $small . ' 800w, ' . substr($file, strlen($root)) . ' ' . (int) $size[0] . 'w"'
                    . ' sizes="(max-width: 768px) 100vw, 768px"';
            }

            $attrs .= $first ? ' fetchpriority="high" decoding="async"' : ' loading="lazy" decoding="async"';
            $first = false;

            return '<img' . $attrs . '>';
        }, $html) ?? $html;
    }
}
