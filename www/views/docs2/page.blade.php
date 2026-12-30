@extends('layout')

{{-- Стара документація — без темної теми (views/layout) --}}
@section('no-theme', '1')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 lg:pt-40 pb-20 flex flex-col lg:flex-row gap-12 relative">
        <!-- Сайдбар з Alpine.js -->
        <aside class="w-full lg:w-64 flex-shrink-0 sidebar" x-data="{ docsMenuOpen: false }">
            <button class="lg:hidden w-full flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-200 mb-4 text-slate-700 font-medium" @click="docsMenuOpen = !docsMenuOpen">
                <span>{{ t('docs.page.contents') }}</span>
                <svg :class="{'rotate-180': docsMenuOpen}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div class="lg:flex lg:flex-col lg:flex-1 lg:min-h-0" :class="{ 'hidden': !docsMenuOpen }">
                {{-- Сайт розділу (driver./help.) — пошук у його шапці ({driver,help}-site/header), інакше — тут, над меню --}}
                @if(\App\SectionSite\SectionSites::current())
                    @push('header-search')
                        @include('partials.docs2-search', ['searchUrl' => $section['search'], 'pageBase' => lurl($section['base'])])
                    @endpush
                @else
                <div class="sidebar-search">
                    @include('partials.docs2-search', ['searchUrl' => $section['search'], 'pageBase' => lurl($section['base'])])
                </div>
                @endif

                <div class="sidebar-nav">
                <nav aria-label="{{ $section['nav'] }}">
                @foreach($menu as $group)
                    <div class="mb-6">
                        <p class="font-bold text-slate-900 uppercase text-xs tracking-wider mb-2">{{ $group['title'] }}</p>
                        <ul>
                            @foreach($group['items'] as $menuItem)
                                @php
                                    $isActive = $slug === $menuItem['slug'] || ($isTab && $parentSlug === $menuItem['slug']);
                                @endphp
                                <li>
                                    <a href="{{ lurl($section['base'] . '/' . $menuItem['slug']) }}"
                                       class="block px-3 py-2 rounded-md text-sm transition-colors duration-200
                                              {{ $isActive ? 'bg-blue-50 text-primary font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                                       @if($isActive) aria-current="page" @endif>
                                        {{ $menuItem['title'] }}
                                        @include('partials.docs-badge', ['badge' => $menuItem['badge'] ?? null, 'class' => 'ml-1'])
                                    </a>
                                    @if($isActive && !empty($menuItem['tabs']))
                                    <ul aria-label="{{ t('docs.page.sections', ['title' => $menuItem['title']]) }}" class="mt-0.5 ml-3 border-l border-slate-200 pl-2">
                                        @foreach($menuItem['tabs'] as $tab)
                                        <li>
                                            <a href="{{ lurl($section['base'] . '/' . $tab['slug']) }}"
                                               class="block px-2 py-1 text-xs transition-colors duration-200
                                                      {{ $activeTabSlug === $tab['slug'] ? 'text-primary font-medium' : 'text-slate-400 hover:text-slate-700' }}"
                                               @if($activeTabSlug === $tab['slug']) aria-current="page" @endif>
                                                {{ $tab['title'] }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
                </nav>
                </div>
            </div>
        </aside>

        <article class="flex-1 min-w-0 content" id="docsContent">
            @include('partials.docs-badge', ['badge' => $parentItem['badge'] ?? null])

            {!! $content !!}

            <!-- Підключення компонента навігації -->
            @include('partials.navigation-buttons', [
                'prevLink' => $prev ? lurl($section['base'] . '/' . $prev['slug']) : null,
                'prevTitle' => $prev['title'] ?? null,
                'nextLink' => $next ? lurl($section['base'] . '/' . $next['slug']) : null,
                'nextTitle' => $next['title'] ?? null
            ])

            @include('partials.related-links', ['groups' => $related ?? []])
        </article>
    </div>

    <!-- Toast Notification -->
    <div id="navToast" class="toast-notification">
        <span id="toastMessage"></span>
    </div>
@endsection

@push('scripts')
@php
    $baseUrl = rtrim($_ENV['APP_URL'] ?? ('https://' . $_SERVER['HTTP_HOST']), '/');
    // Назва сторінки без назви розділу (її контролер додає до <title> посібника водія)
    $docTitle = $docTitle ?? $meta['title'] ?? $slug;
    $breadcrumbs = [
        ["position" => 1, "name" => "Garage24", "item" => \App\I18n\LocalizedUrl::absolute('/')],
        ["position" => 2, "name" => $section['breadcrumb'], "item" => \App\I18n\LocalizedUrl::absolute($section['base'])],
    ];
    if ($isTab && $parentItem) {
        $breadcrumbs[] = ["position" => 3, "name" => $parentItem['title'], "item" => \App\I18n\LocalizedUrl::absolute($section['base'] . '/' . $parentItem['slug'])];
        $breadcrumbs[] = ["position" => 4, "name" => $docTitle, "item" => \App\I18n\LocalizedUrl::absolute($section['base'] . '/' . $slug)];
    } else {
        $breadcrumbs[] = ["position" => 3, "name" => $docTitle, "item" => \App\I18n\LocalizedUrl::absolute($section['base'] . '/' . $slug)];
    }
@endphp
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": @json(array_map(fn($b) => ["@type" => "ListItem"] + $b, $breadcrumbs))
}
</script>
@php
    $articleImage = !empty($meta['image'])
        ? (str_starts_with($meta['image'], 'http') ? $meta['image'] : $baseUrl . $meta['image'])
        : $baseUrl . \App\Screens\ScreenRegistry::instance()->image('cabinet-dashboard')['path'];
@endphp
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TechArticle",
  "headline": "{{ addslashes($docTitle) }}",
  "description": "{{ addslashes($meta['description'] ?? '') }}",
  "image": "{{ $articleImage }}",
  "url": "{{ \App\I18n\LocalizedUrl::canonical() }}",
  "inLanguage": "uk",
  "publisher": {
    "@type": "Organization",
    "name": "Garage24",
    "url": "{{ $baseUrl }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ $baseUrl }}/assets/img/logo.jpg"
    }
  },
  "isPartOf": {
    "@type": "WebSite",
    "name": "Garage24",
    "url": "{{ $baseUrl }}"
  }
}
</script>
<script src="/assets/js/docs.js?v={{ time() }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('#docsContent img').forEach(img => {
            img.addEventListener('error', function () {
                const placeholder = document.createElement('div');
                placeholder.className = 'screenshot-placeholder';
                placeholder.innerHTML = '<div class="screenshot-placeholder-icon">&#128247;</div><div class="screenshot-placeholder-label"><strong>' + {!! t_js('docs.placeholder.title') !!} + '</strong><span>' + {!! t_js('docs.placeholder.text') !!} + '</span></div>';
                this.closest('p, .screenshot-content, .screenshot-phone-content')?.replaceWith(placeholder)
                    ?? this.replaceWith(placeholder);
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const nav = document.querySelector('.sidebar-nav');
        const activeLink = nav?.querySelector('[aria-current="page"]');
        if (nav && activeLink) {
            const navRect = nav.getBoundingClientRect();
            const linkRect = activeLink.getBoundingClientRect();
            nav.scrollTop += linkRect.top - navRect.top - nav.clientHeight / 2 + activeLink.clientHeight / 2;
        }

        const urlParams = new URLSearchParams(window.location.search);
        const query = urlParams.get('highlight');

        if (query) {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = query;
                const clearBtn = document.getElementById('searchClear');
                if (clearBtn) clearBtn.style.display = 'block';
            }

            const content = document.getElementById('docsContent');
            if (content) {
                const regex = new RegExp(`(${query})`, 'gi');
                const walk = document.createTreeWalker(content, NodeFilter.SHOW_TEXT, null, false);
                let node;
                while (node = walk.nextNode()) {
                    if (node.nodeValue.match(regex)) {
                        const span = document.createElement('span');
                        span.innerHTML = node.nodeValue.replace(regex, '<mark>$1</mark>');
                        node.parentNode.replaceChild(span, node);
                    }
                }
            }
        }
    });
</script>
@endpush
