{{--
    Картка статті в списку блогу. $post — запис BlogStore (+ date timestamp, reading_minutes), $categoryStyles.
    $variant: featured (велика, ліва частина мозаїки) | side (дві поруч із головною) | grid (сітка; у вигляді «список» —
    горизонтальна, app.css .blog-posts[data-view=list]). Уся картка — посилання (after:inset-0 на заголовку).
--}}
@php
    $variant = $variant ?? 'grid';
    $cardCategory = \App\Blog\BlogCategory::of($post);
    $cardStyle = $categoryStyles[$cardCategory];
    $isFeatured = $variant === 'featured';
@endphp
<article class="blog-card group relative flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-300 hover:border-slate-300 hover:shadow-xl hover:shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700 dark:hover:shadow-black/30 {{ $isFeatured ? 'blog-card-featured w-full' : '' }}">
    <div class="blog-card-image relative overflow-hidden bg-slate-100 dark:bg-slate-800 {{ $isFeatured ? 'aspect-[16/9] lg:aspect-auto lg:flex-1 lg:min-h-[20rem]' : 'aspect-[16/9]' }}">
        @if(!empty($post['image']))
            <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" @if($isFeatured) fetchpriority="high" @else loading="lazy" @endif
                 class="absolute inset-0 h-full w-full object-cover object-left-top transition-transform duration-700 group-hover:scale-[1.04]">
        @else
            {{-- Немає обкладинки — градієнт кольору рубрики з її іконкою, а не порожня сіра плашка --}}
            <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br {{ $cardStyle['cover'] }} transition-transform duration-700 group-hover:scale-[1.04]" aria-hidden="true">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(255,255,255,0.25),transparent_60%)]"></div>
                @include('partials.icon', ['name' => $cardStyle['icon'], 'class' => ($isFeatured ? 'h-24 w-24' : 'h-12 w-12') . ' relative text-white/80'])
            </div>
        @endif
    </div>
    <div class="blog-card-body flex flex-col {{ $isFeatured ? 'p-6 sm:p-8' : 'p-5 sm:p-6' }}">
        <div class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate-500 dark:text-slate-400">
            <a href="{{ lurl('/blog/' . $cardCategory) }}" class="relative z-10 inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $cardStyle['badge'] }}">@include('partials.icon', ['name' => $cardStyle['icon'], 'class' => 'h-3.5 w-3.5']){{ t("blog.categories.{$cardCategory}.name") }}</a>
            <span class="inline-flex items-center gap-1.5">
                <time datetime="{{ date('Y-m-d', $post['date']) }}">{{ date('d.m.Y', $post['date']) }}</time>
                <span aria-hidden="true">·</span>
                <span>{{ t('blog.post.reading_time', ['min' => $post['reading_minutes'] ?? 1]) }}</span>
            </span>
        </div>
        <h2 class="{{ $isFeatured ? 'text-2xl sm:text-3xl leading-tight' : 'text-lg leading-snug' }} font-bold tracking-tight text-slate-900 dark:text-white">
            <a href="{{ lurl('/blog/' . $post['slug']) }}" class="after:absolute after:inset-0 transition-colors group-hover:text-primary dark:group-hover:text-blue-400">{{ $post['title'] }}</a>
        </h2>
        {{-- Анонс: у бічних картках мозаїки сховано (мало місця), у вигляді «список» показується всім (app.css) --}}
        <p class="mt-3 {{ $isFeatured ? 'line-clamp-3 sm:text-lg' : 'line-clamp-2 text-sm' }} {{ $variant === 'side' ? 'hidden' : '' }} leading-relaxed text-slate-600 dark:text-slate-400">{{ $post['preview'] }}</p>
    </div>
</article>
