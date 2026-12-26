{{--
    САЙТ ПЕРСОНАЛУ (app/SectionSite, розділ «help»): підвал домену help.g24.com.ua — посилання на основний сайт (що це,
    ціни, блог), посібник водія й політика. Посилання на основний домен будує lurl (SectionSite::link). Основний лендінг —
    views/partials/footer.blade.php.
--}}
<footer class="bg-slate-900 text-slate-300 py-10 border-t border-slate-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 space-y-6 text-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <p class="text-slate-200 font-semibold">{{ t('help.site.footer_pitch') }}</p>
            <a href="{{ lurl('/pricing') }}" class="inline-flex justify-center px-5 py-2.5 rounded-lg font-semibold text-white bg-primary hover:bg-blue-700 transition">{{ t('help.site.try') }}</a>
        </div>
        <div class="flex flex-wrap gap-x-6 gap-y-2">
            <a href="{{ lurl('/') }}" class="hover:text-white transition-colors">{{ t('help.site.about') }}</a>
            <a href="{{ lurl('/features') }}" class="hover:text-white transition-colors">{{ t('nav.features') }}</a>
            <a href="{{ lurl('/pricing') }}" class="hover:text-white transition-colors">{{ t('nav.pricing') }}</a>
            <a href="{{ lurl('/blog') }}" class="hover:text-white transition-colors">{{ t('nav.blog') }}</a>
            <a href="{{ \App\SectionSite\SectionSites::driver()->url() }}" class="hover:text-white transition-colors">{{ t('driver.index.title') }}</a>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 justify-between border-t border-slate-800 pt-6">
            <p>&copy; {{ date('Y') }} Garage24. {{ t('footer.rights') }}</p>
            <a href="{{ lurl('/privacy') }}" class="hover:text-white transition-colors">{{ t('footer.privacy') }}</a>
        </div>
    </div>
</footer>
