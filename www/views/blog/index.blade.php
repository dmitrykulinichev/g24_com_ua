@extends('layout')

{{-- Темна тема блогу — власні dark:-класи, без автоматичних відповідників (views/layout) --}}
@section('theme-manual', '1')

@php
    // Мозаїка вгорі сторінки: головна стаття + дві поруч; решта — сітка 3 в ряд (12 на сторінці = 1 + 2 + 9)
    $featured = $posts[0] ?? null;
    $side = array_slice($posts, 1, 2);
    $rest = array_slice($posts, 3);
@endphp

@section('content')
    <!-- Шапка: заголовок і пошук (⌘K), під ними — рубрики вкладками й перемикач вигляду -->
    <section class="relative border-b border-slate-200 pt-28 lg:pt-32 dark:border-slate-800">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 pb-8 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">{{ $category ? t("blog.categories.{$category}.title") : t('blog.index.title') }}</h1>
                    <p class="mt-3 text-slate-600 sm:text-lg dark:text-slate-400">{{ $category ? t("blog.categories.{$category}.subtitle") : t('blog.index.subtitle') }}</p>
                </div>
                @include('blog.search')
            </div>

            <div class="flex items-end justify-between gap-6">
                @if(count($categories) > 1)
                    <!-- Рубрики (App\Blog\BlogCategory) вкладками: іконка кольору рубрики, назва, кількість; поточна — лінія знизу -->
                    <nav class="blog-tabs -mx-4 flex min-w-0 gap-1 overflow-x-auto px-4 sm:mx-0 sm:gap-2 sm:px-0 [scrollbar-width:none]" aria-label="{{ t('blog.index.categories') }}">
                        @foreach(array_merge(['all'], $categories) as $c)
                            @php
                                $isAll = $c === 'all';
                                $isActive = $isAll ? $category === null : $category === $c;
                                $style = $categoryStyles[$c];
                            @endphp
                            <a href="{{ lurl($isAll ? '/blog' : '/blog/' . $c) }}" @if($isActive) aria-current="page" @endif
                               class="group relative flex shrink-0 items-center gap-2 whitespace-nowrap px-3 pb-4 pt-1 text-sm font-medium transition-colors {{ $isActive ? 'text-slate-900 dark:text-white' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">
                                <span class="{{ $style['dot'] }}">@include('partials.icon', ['name' => $style['icon'], 'class' => 'h-4 w-4'])</span>
                                {{ $isAll ? t('blog.index.all') : t("blog.categories.{$c}.name") }}
                                <span class="rounded-full px-1.5 text-xs tabular-nums {{ $isActive ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">{{ $categoryCounts[$c] ?? 0 }}</span>
                                <span class="absolute inset-x-2 -bottom-px h-0.5 rounded-full transition-opacity {{ $style['bar'] }} {{ $isActive ? 'opacity-100' : 'opacity-0 group-hover:opacity-30' }}"></span>
                            </a>
                        @endforeach
                    </nav>
                @else
                    <span></span>
                @endif

                <!-- Вигляд сітки: плитка або список (запам'ятовується в браузері, blogView); на телефоні завжди одна колонка -->
                <div class="mb-3 hidden shrink-0 items-center rounded-lg bg-slate-100 p-0.5 sm:flex dark:bg-slate-800" role="group" aria-label="{{ t('blog.index.view') }}">
                    <button type="button" data-blog-view="grid" title="{{ t('blog.index.view_grid') }}" aria-label="{{ t('blog.index.view_grid') }}" class="blog-view-btn rounded-md p-1.5 text-slate-500 transition-colors hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                        @include('partials.icon', ['name' => 'squares', 'class' => 'h-4 w-4'])
                    </button>
                    <button type="button" data-blog-view="list" title="{{ t('blog.index.view_list') }}" aria-label="{{ t('blog.index.view_list') }}" class="blog-view-btn rounded-md p-1.5 text-slate-500 transition-colors hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div class="container mx-auto px-4 pt-8 pb-20 sm:px-6 lg:px-8 lg:pt-10">
        @if($featured)
            <!-- Статті: у вигляді «плитка» — мозаїка (головна на дві висоти + дві поруч) і сітка 3 в ряд;
                 у вигляді «список» — усі, включно з мозаїкою, рядками (app.css .blog-posts[data-view=list]) -->
            <div id="blogPosts" class="blog-posts">
                <div class="blog-bento grid gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:grid-rows-2">
                    <div class="blog-bento-main flex sm:col-span-2 lg:row-span-2">
                        @include('blog.card', ['post' => $featured, 'variant' => 'featured'])
                    </div>
                    @foreach($side as $post)
                        @include('blog.card', ['post' => $post, 'variant' => 'side'])
                    @endforeach
                </div>

                @if($rest)
                    <div class="blog-grid mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($rest as $post)
                            @include('blog.card', ['post' => $post, 'variant' => 'grid'])
                        @endforeach
                    </div>
                @endif
            </div>

            @include('blog.pagination')
        @else
            <p class="py-12 text-center text-slate-500 dark:text-slate-400">{{ t('blog.index.empty') }}</p>
        @endif

        @include('blog.cta')
    </div>
@endsection

@push('scripts')
<script>
    // Плитка / список: вибір відвідувача пам'ятаємо; на телефоні завжди одна колонка, перемикач лише sm+
    (function () {
        const posts = document.getElementById('blogPosts');
        const buttons = document.querySelectorAll('[data-blog-view]');
        const apply = (view) => {
            if (posts) posts.dataset.view = view;
            buttons.forEach((b) => b.classList.toggle('is-active', b.dataset.blogView === view));
        };
        let saved = 'grid';
        try { saved = localStorage.getItem('blogView') || 'grid'; } catch (e) {}
        apply(saved === 'list' ? 'list' : 'grid');
        buttons.forEach((b) => b.addEventListener('click', () => {
            apply(b.dataset.blogView);
            try { localStorage.setItem('blogView', b.dataset.blogView); } catch (e) {}
        }));
    })();
</script>
@endpush
