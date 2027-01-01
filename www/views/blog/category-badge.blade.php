{{-- Мітка рубрики статті (посилання на рубрику): іконка й назва кольору рубрики (App\Blog\BlogCategory::style).
     $category; $size — sm (картки) | md (сторінка статті); $class — додаткові класи. --}}
@php
    $badgeStyle = \App\Blog\BlogCategory::style($category);
    $badgeMd = ($size ?? 'sm') === 'md';
@endphp
<a href="{{ lurl('/blog/' . $category) }}"
   class="blog-badge relative z-10 inline-flex items-center rounded-full font-semibold ring-1 ring-inset {{ $badgeMd ? 'gap-1.5 px-3 py-1 text-xs' : 'gap-1 px-2.5 py-0.5 text-xs' }} {{ $badgeStyle['badge'] }} {{ $class ?? '' }}">
    @include('partials.icon', ['name' => $badgeStyle['icon'], 'class' => $badgeMd ? 'h-4 w-4' : 'h-3.5 w-3.5'])
    {{ t("blog.categories.{$category}.name") }}
</a>
