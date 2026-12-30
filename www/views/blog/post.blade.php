@extends('layout')

{{-- Темна тема блогу — власні dark:-класи, без автоматичних відповідників (views/layout) --}}
@section('theme-manual', '1')

@section('content')
    @php
        $categoryBadge = $categoryStyles[$category]['badge'];
    @endphp

    <!-- Сторінка статті: ліворуч шапка (шлях, рубрика, заголовок, анонс, дата, час читання) і текст,
         праворуч від самого верху — зміст і заклик (бічна колонка липка) -->
    <div class="relative">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-[32rem] bg-gradient-to-b from-slate-50 to-white dark:from-slate-900/60 dark:to-slate-950"></div>
        <div class="pointer-events-none absolute -top-24 right-0 h-72 w-72 rounded-full bg-blue-100/60 blur-3xl dark:bg-blue-500/10"></div>
        <div class="container relative mx-auto px-4 pt-28 pb-20 sm:px-6 lg:px-8 lg:pt-36">
        <div class="grid gap-12 lg:grid-cols-[minmax(0,48rem)_18rem] lg:justify-between xl:grid-cols-[minmax(0,48rem)_20rem]">
            <div class="min-w-0">
                <header class="mb-10 border-b border-slate-200/70 pb-10 dark:border-slate-800">
                    <nav class="mb-6 flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400" aria-label="breadcrumb">
                        <a href="{{ lurl('/blog') }}" class="hover:text-primary dark:hover:text-blue-400">{{ t('nav.blog') }}</a>
                        <span aria-hidden="true">/</span>
                        <a href="{{ lurl('/blog/' . $category) }}" class="hover:text-primary dark:hover:text-blue-400">{{ t("blog.categories.{$category}.name") }}</a>
                    </nav>
                    <div class="max-w-4xl">
                        <a href="{{ lurl('/blog/' . $category) }}" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $categoryBadge }}">@include('partials.icon', ['name' => $categoryStyles[$category]['icon'], 'class' => 'h-4 w-4']){{ t("blog.categories.{$category}.name") }}</a>
                        <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl lg:text-5xl dark:text-white">{{ $title }}</h1>
                        @if(!empty($meta['description']))
                            <p class="mt-5 text-lg leading-relaxed text-slate-600 sm:text-xl dark:text-slate-400">{{ $meta['description'] }}</p>
                        @endif
                        <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-500 dark:text-slate-400">
                            <span class="inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                <time datetime="{{ date('Y-m-d', $meta['date']) }}">{{ date('d.m.Y', $meta['date']) }}</time>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                {{ t('blog.post.reading_time', ['min' => $readingMinutes]) }}
                            </span>
                        </div>
                    </div>
                </header>
                <article class="content blog-content max-w-3xl" id="blogContent">
                    {!! $content !!}
                </article>

                <!-- Попередня й наступна статті -->
                @if($older || $newer)
                    <nav class="mt-12 grid max-w-3xl gap-4 sm:grid-cols-2" aria-label="{{ t('blog.index.pagination') }}">
                        @if($newer)
                            <a href="{{ lurl("/blog/{$newer['slug']}") }}" class="group rounded-2xl border border-slate-200 p-5 transition hover:border-primary/40 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-blue-400/40">
                                <span class="text-sm text-slate-500 dark:text-slate-400">&larr; {{ t('blog.index.newer') }}</span>
                                <span class="mt-1 block font-semibold leading-snug text-slate-900 group-hover:text-primary dark:text-white dark:group-hover:text-blue-400">{{ $newer['title'] }}</span>
                            </a>
                        @else
                            <span class="hidden sm:block"></span>
                        @endif
                        @if($older)
                            <a href="{{ lurl("/blog/{$older['slug']}") }}" class="group rounded-2xl border border-slate-200 p-5 text-right transition hover:border-primary/40 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-blue-400/40">
                                <span class="text-sm text-slate-500 dark:text-slate-400">{{ t('blog.index.older') }} &rarr;</span>
                                <span class="mt-1 block font-semibold leading-snug text-slate-900 group-hover:text-primary dark:text-white dark:group-hover:text-blue-400">{{ $older['title'] }}</span>
                            </a>
                        @endif
                    </nav>
                @endif

                <div class="max-w-3xl">
                    @include('partials.related-links', ['groups' => $related ?? []])
                </div>
            </div>

            <!-- Бічна колонка: зміст і заклик (на телефоні зміст — над текстом не потрібен, лише на широкому екрані) -->
            <aside class="hidden lg:block">
                <div class="sticky top-28 space-y-6 lg:mt-9">
                    @if(count($toc) > 1)
                        <nav class="blog-toc rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900" aria-label="{{ t('blog.post.contents') }}">
                            <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ t('blog.post.contents') }}</p>
                            <ol class="space-y-2 text-sm">
                                @foreach($toc as $tocItem)
                                    <li><a href="#{{ $tocItem['id'] }}" data-toc="{{ $tocItem['id'] }}" class="block border-l-2 border-transparent pl-3 leading-snug text-slate-600 transition-colors hover:text-primary dark:text-slate-400 dark:hover:text-blue-400">{{ $tocItem['title'] }}</a></li>
                                @endforeach
                            </ol>
                        </nav>
                    @endif
                    <div class="rounded-2xl bg-slate-900 p-6 text-white dark:bg-slate-900 dark:ring-1 dark:ring-slate-800">
                        <p class="text-lg font-bold leading-snug">{{ t('landing.hero.title_1') }} {{ t('landing.hero.title_2') }}</p>
                        <p class="mt-2 text-sm text-slate-300">{{ t('landing.cta.setup_note') }}</p>
                        <a href="{{ lurl('/pricing') }}" class="btn-primary mt-5 block w-full py-2.5 text-sm">{{ t('landing.cta.start') }}</a>
                    </div>
                </div>
            </aside>
        </div>

        @include('blog.cta')
    </div>
    </div>

    @include('blog.edge-arrows', [
        'prev' => $newer ? ['href' => lurl("/blog/{$newer['slug']}"), 'label' => $newer['title']] : null,
        'next' => $older ? ['href' => lurl("/blog/{$older['slug']}"), 'label' => $older['title']] : null,
    ])
@endsection

@push('scripts')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $meta['title'] ?? '' }}",
  "description": "{{ $meta['description'] ?? '' }}",
  "datePublished": "{{ date('c', $meta['date']) }}",
  "dateModified": "{{ date('c', $meta['updated'] ?? $meta['date']) }}",
  "image": "{{ isset($meta['image']) ? (str_starts_with($meta['image'], 'http') ? $meta['image'] : rtrim($_ENV['APP_URL'] ?? '', '/') . $meta['image']) : '' }}",
  "url": "{{ \App\I18n\LocalizedUrl::canonical() }}",
  "author": {
    "@type": "Organization",
    "name": "Garage24",
    "url": "{{ rtrim($_ENV['APP_URL'] ?? '', '/') }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Garage24",
    "url": "{{ rtrim($_ENV['APP_URL'] ?? '', '/') }}"
  }
}
</script>
<!-- Зміст статті: підсвічуємо розділ, який зараз читають -->
<script>
    (function () {
        const links = document.querySelectorAll('[data-toc]');
        if (!links.length) return;
        const headings = [...links].map((a) => document.getElementById(a.dataset.toc)).filter(Boolean);
        // Активний — останній розділ, заголовок якого вже вище третини екрана
        const update = () => {
            const line = window.innerHeight * 0.3;
            let current = null;
            headings.forEach((h) => { if (h.getBoundingClientRect().top <= line) current = h.id; });
            links.forEach((a) => a.classList.toggle('is-active', a.dataset.toc === current));
        };
        window.addEventListener('scroll', update, { passive: true });
        update();
    })();
</script>
<!-- Скрипт для підсвічування тексту -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const query = urlParams.get('highlight');

        if (query) {
            const content = document.getElementById('blogContent');
            if (content) {
                // Запит і текст екрануємо: ?highlight= з адреси не має ламати регулярку чи вставляти розмітку
                const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
                const escapeHtml = (text) => text.replace(/[&<>"']/g, (c) => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
                const walk = document.createTreeWalker(content, NodeFilter.SHOW_TEXT, null, false);
                let node;
                const nodesToReplace = [];

                while (node = walk.nextNode()) {
                    if (node.nodeValue.match(regex)) {
                        nodesToReplace.push(node);
                    }
                }

                nodesToReplace.forEach(node => {
                    const span = document.createElement('span');
                    span.innerHTML = escapeHtml(node.nodeValue).replace(regex, '<mark>$1</mark>');
                    node.parentNode.replaceChild(span, node);
                });
            }
        }
    });
</script>
@endpush