@php
    // Адреса сторінки без мовного префікса — для підсвітки активного пункту (app/I18n/Locale)
    $currentUri = \App\I18n\Locale::path();
    $isDarkBg = $darkBg ?? false;
    $navItems = [
        ['path' => '/features', 'title' => t('nav.features')],
        ['path' => '/target', 'title' => t('nav.target')],
        ['path' => '/pricing', 'title' => t('nav.pricing')],
        ['path' => '/blog', 'title' => t('nav.blog')],
        // Документація — два посібники на своїх доменах (app/SectionSite), мовою сторінки: розкривний список
        ['path' => '/help', 'title' => t('nav.docs'), 'children' => [
            ['title' => t('nav.docs_staff'), 'url' => \App\SectionSite\SectionSites::help()->sectionUrl(lurl('/help'))],
            ['title' => t('nav.docs_driver'), 'url' => \App\SectionSite\SectionSites::driver()->sectionUrl(lurl('/driver'))],
        ]],
        ['path' => '/contacts', 'title' => t('nav.contacts')],
    ];
@endphp

<header
    x-data="{
        isOpen: false,
        scrolled: false,
        isDarkBg: {{ $isDarkBg ? 'true' : 'false' }}
    }"
    @scroll.window="scrolled = (window.scrollY > 20)"
    class="fixed top-0 w-full z-[999] transition-all duration-300 border-b dark:bg-slate-950/90 dark:border-slate-800 dark:shadow-none dark:backdrop-blur"
    :class="{
        'bg-white shadow-md border-slate-200': scrolled,
        'bg-white border-transparent': isOpen && !scrolled,
        'bg-transparent border-transparent': !scrolled && !isOpen && isDarkBg,
        'bg-white border-slate-100': !scrolled && !isOpen && !isDarkBg
    }"
>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center justify-between h-20">
            <!-- Логотип -->
            <a href="{{ lurl('/') }}" class="flex items-center gap-3 group relative z-[1000]">
                <div class="relative overflow-hidden rounded-lg shadow-sm group-hover:shadow-md transition-all duration-300">
                    <img src="/assets/img/logo-80.webp" width="45" height="40" alt="Garage24 Logo" class="h-10 w-auto transform group-hover:scale-105 transition-transform duration-500">
                </div>
                <span
                    class="font-bold text-xl tracking-tight transition-colors duration-300 dark:text-white"
                    :class="{
                        'text-slate-800': scrolled || isOpen || !isDarkBg,
                        'text-white': !scrolled && !isOpen && isDarkBg
                    }"
                >
                    Garage24
                </span>
            </a>

            <!-- Десктопне меню -->
            <div class="hidden lg:flex items-center gap-8">
                <div class="flex items-center gap-1">
                    @foreach($navItems as $item)
                        @if(!empty($item['children']))
                        <div class="relative" x-data="{ open: false }" @click.away="open = false" @keydown.escape="open = false">
                            <button type="button" @click="open = !open" :aria-expanded="open"
                                class="inline-flex items-center gap-1 px-3 py-2 text-sm font-medium rounded-md transition-colors duration-200 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800"
                                :class="{
                                    'text-slate-600 hover:text-slate-900 hover:bg-slate-50': scrolled || !isDarkBg,
                                    'text-white/80 hover:text-white hover:bg-white/10': !scrolled && isDarkBg
                                }">
                                {{ $item['title'] }}
                                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-transition style="display: none;"
                                 class="absolute left-0 mt-2 w-60 rounded-xl bg-white shadow-lg ring-1 ring-slate-100 py-2 z-[1001] dark:bg-slate-900 dark:ring-slate-800">
                                @foreach($item['children'] as $child)
                                    <a href="{{ $child['url'] }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-primary dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">{{ $child['title'] }}</a>
                                @endforeach
                            </div>
                        </div>
                        @continue
                        @endif
                        <a href="{{ $item['url'] ?? lurl($item['path']) }}"
                           class="relative px-3 py-2 text-sm font-medium rounded-md transition-colors duration-200 {{ str_starts_with($currentUri, $item['path']) ? 'dark:bg-slate-800 dark:text-blue-400' : 'dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800' }}"
                           :class="{
                               'text-primary bg-blue-50': '{{ $currentUri }}'.startsWith('{{ $item['path'] }}') && (scrolled || !isDarkBg),
                               'text-white bg-white/10': '{{ $currentUri }}'.startsWith('{{ $item['path'] }}') && !scrolled && isDarkBg,
                               'text-slate-600 hover:text-slate-900 hover:bg-slate-50': !'{{ $currentUri }}'.startsWith('{{ $item['path'] }}') && (scrolled || !isDarkBg),
                               'text-white/80 hover:text-white hover:bg-white/10': !'{{ $currentUri }}'.startsWith('{{ $item['path'] }}') && !scrolled && isDarkBg
                           }"
                        >
                            {{ $item['title'] }}
                        </a>
                    @endforeach
                </div>

                <!-- Розділювач -->
                <div class="h-6 w-px transition-colors duration-300 dark:!bg-slate-700"
                     :class="{ 'bg-slate-200': scrolled || !isDarkBg, 'bg-white/20': !scrolled && isDarkBg }"></div>

                @hasSection('themeable')
                    @include('partials.theme-toggle')
                @endif
                @include('partials.language-switcher', ['variant' => 'desktop'])

                <!-- Кнопка входу -->
                <a href="https://app.g24.com.ua/login" target="_blank"
                   class="group flex items-center gap-2 px-5 py-2.5 text-sm font-semibold rounded-full transition-all duration-300 shadow-sm hover:shadow dark:!bg-slate-900 dark:!text-slate-200 dark:!border-slate-700 dark:hover:!border-slate-500"
                   :class="{
                       'text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 hover:text-primary hover:border-primary/30': scrolled || !isDarkBg,
                       'text-white bg-white/10 border border-white/30 hover:bg-white/20 hover:border-white/50': !scrolled && isDarkBg
                   }"
                >
                    <span>{{ t('nav.login') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-300">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <!-- Мобільна кнопка -->
            <button class="lg:hidden p-2 focus:outline-none transition-colors duration-300 relative z-[1000] dark:text-slate-300"
                :class="{ 'text-slate-600 hover:text-slate-900': scrolled || isOpen || !isDarkBg, 'text-white hover:text-white/80': !scrolled && !isOpen && isDarkBg }"
                @click="isOpen = !isOpen" aria-label="{{ t('nav.menu') }}">
                <div class="w-6 h-6 relative flex flex-col justify-center gap-1.5">
                    <span class="block w-full h-0.5 bg-current rounded-full transition-all duration-300" :class="{ 'rotate-45 translate-y-2': isOpen }"></span>
                    <span class="block w-full h-0.5 bg-current rounded-full transition-all duration-300" :class="{ 'opacity-0': isOpen }"></span>
                    <span class="block w-full h-0.5 bg-current rounded-full transition-all duration-300" :class="{ '-rotate-45 -translate-y-2': isOpen }"></span>
                </div>
            </button>
        </nav>
    </div>

    <!-- Мобільне меню (Slide Down) -->
    <div
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="lg:hidden absolute top-0 left-0 w-full bg-white border-b border-slate-100 shadow-lg pt-20 z-[998] dark:bg-slate-950 dark:border-slate-800"
        style="display: none;"
        @click.away="isOpen = false"
    >
        <div class="container mx-auto px-4 py-6 flex flex-col gap-2">
            @foreach($navItems as $item)
                @if(!empty($item['children']))
                    <div class="px-4 pt-3 pb-1 text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $item['title'] }}</div>
                    @foreach($item['children'] as $child)
                        <a href="{{ $child['url'] }}" class="block pl-8 pr-4 py-3 rounded-lg text-base font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white" @click="isOpen = false">{{ $child['title'] }}</a>
                    @endforeach
                    @continue
                @endif
                <a href="{{ $item['url'] ?? lurl($item['path']) }}"
                   class="block px-4 py-3 rounded-lg text-base font-medium transition-colors
                          {{ str_starts_with($currentUri, $item['path']) ? 'bg-blue-50 text-primary dark:bg-slate-800 dark:text-blue-400' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}"
                   @click="isOpen = false">
                    {{ $item['title'] }}
                </a>
            @endforeach

            @include('partials.language-switcher', ['variant' => 'mobile'])
            @hasSection('themeable')
                @include('partials.theme-toggle', ['variant' => 'mobile'])
            @endif

            <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                <a href="https://app.g24.com.ua/login" target="_blank"
                   class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                    <span>{{ t('nav.login_mobile') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</header>