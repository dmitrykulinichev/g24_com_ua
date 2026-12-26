{{--
    САЙТ ПЕРСОНАЛУ (app/SectionSite, розділ «help»): шапка домену help.g24.com.ua — логотип (на головну посібника), назва
    розділу, пошук (стек header-search, views/docs2/page.blade.php), мова й кнопка на основний сайт (ліди: ціни й заявка).
    Посібник водія (views/driver-site) такої кнопки не має. Основний лендінг — views/partials/header.blade.php.
--}}
<header x-data="{ scrolled: true, isDarkBg: false }" class="fixed top-0 w-full z-[999] bg-white border-b border-slate-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        @php($headerSearch = trim($__env->yieldPushContent('header-search')))
        <nav class="flex items-center justify-between gap-3 sm:gap-6 h-20">
            <a href="{{ lurl('/help') }}" class="flex items-center gap-3 flex-shrink-0">
                <img src="/assets/img/logo-80.webp" width="45" height="40" alt="Garage24" class="h-10 w-auto rounded-lg shadow-sm">
                <span class="{{ $headerSearch ? 'hidden sm:inline' : '' }} font-bold text-xl tracking-tight text-slate-800">Garage24</span>
                <span class="hidden {{ $headerSearch ? 'lg:inline' : 'sm:inline' }} text-sm text-slate-500 border-l border-slate-200 pl-3">{{ t('help.index.title') }}</span>
            </a>
            @if($headerSearch)
                <div class="flex-1 min-w-0 max-w-md">{!! $headerSearch !!}</div>
            @endif
            <div class="flex items-center gap-3 flex-shrink-0">
                @include('partials.language-switcher', ['variant' => 'desktop'])
                <a href="{{ lurl('/pricing') }}" class="hidden md:inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold text-white bg-primary hover:bg-blue-700 transition">{{ t('help.site.try') }}</a>
            </div>
        </nav>
    </div>
</header>
