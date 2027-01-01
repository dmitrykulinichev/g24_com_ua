<?php

namespace App\Blog;

use App\Theme\DarkImage;

/**
 * Картинки в тексті статті — для швидкості (PageSpeed: LCP, CLS):
 *   - width/height з самого файлу, щоб сторінка не стрибала під час завантаження;
 *   - перша картинка — fetchpriority="high" (найчастіше це найбільший елемент екрана), решта — loading="lazy";
 *   - є поруч файл .webp (той самий шлях, інше розширення) — віддаємо його; немає — оригінал.
 *   - є ще й «<ім'я>-800.webp» — srcset: телефону вужча копія (PageSpeed «Improve image delivery»);
 *   - є темна версія поруч («….dark.webp», app/Theme/DarkImage) — дві <img>, CSS показує ту, що під тему
 *     (.theme-img-light / .theme-img-dark, як у views/partials/screen).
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

            $served = self::servedPath($path, $root);
            if ($served !== $path) {
                $attrs = str_replace('src="' . $path . '"', 'src="' . $served . '"', $attrs);
                $file = $root . $served;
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

            $dark = DarkImage::find(substr($file, strlen($root)), $root);
            if (!$dark) {
                return '<img' . $attrs . '>';
            }
            // Темна — без srcset світлої і завжди lazy: прихована картинка не вантажиться
            $darkAttrs = preg_replace('/\s(src|srcset|sizes|width|height|fetchpriority|loading)="[^"]*"/', '', $attrs);
            $darkAttrs .= ' src="' . $dark['src'] . '"' . ($dark['width'] ? ' width="' . $dark['width'] . '" height="' . $dark['height'] . '"' : '') . ' loading="lazy"';

            return '<img' . self::withClass($attrs, 'theme-img-light') . '><img' . self::withClass($darkAttrs, 'theme-img-dark') . '>';
        }, $html) ?? $html;
    }

    /** Адреси локальних картинок тексту (markdown) — ті самі файли, що їх віддає сторінка; для карти сайту. @return list<string> */
    public static function paths(string $markdown, ?string $root = null): array
    {
        $root ??= BlogStore::root();
        preg_match_all('/!\[[^\]]*\]\((\/assets\/[^)\s"?#]+)/', $markdown, $m);
        $paths = array_map(fn ($path) => self::servedPath($path, $root), $m[1]);

        return array_values(array_unique(array_filter($paths, fn ($path) => is_file($root . $path))));
    }

    /** Є поруч .webp — сторінка віддає його замість png/jpg. */
    private static function servedPath(string $path, string $root): string
    {
        $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $path);

        return is_file($root . $webp) ? $webp : $path;
    }

    private static function withClass(string $attrs, string $class): string
    {
        return preg_match('/\sclass="/', $attrs)
            ? preg_replace('/\sclass="/', ' class="' . $class . ' ', $attrs, 1)
            : $attrs . ' class="' . $class . '"';
    }
}
