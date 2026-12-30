{{-- Заклик спробувати Garage24 під списком статей і під статтею — тексти головної (landing.cta) --}}
<aside class="relative mt-16 overflow-hidden rounded-3xl bg-slate-900 ring-1 ring-transparent dark:ring-slate-800 px-6 py-10 text-center sm:px-12 sm:py-14 lg:mt-20">
    <div class="pointer-events-none absolute -top-20 -left-20 h-64 w-64 rounded-full bg-primary/40 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-10 h-64 w-64 rounded-full bg-blue-400/20 blur-3xl"></div>
    <div class="relative mx-auto max-w-2xl">
        <p class="text-2xl font-bold text-white sm:text-3xl">{{ t('landing.cta.title') }}</p>
        <p class="mt-4 text-slate-300 sm:text-lg">{{ t('landing.cta.text') }}</p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ lurl('/pricing') }}" class="btn-primary px-8 py-3.5 shadow-lg shadow-blue-500/30">{{ t('landing.cta.start') }}</a>
            <a href="{{ lurl('/features') }}" class="inline-flex items-center justify-center rounded-lg px-8 py-3.5 font-semibold text-white ring-1 ring-white/25 transition-colors hover:bg-white/10">{{ t('nav.features') }}</a>
        </div>
        <p class="mt-5 text-sm text-slate-400">{{ t('landing.cta.note') }}</p>
    </div>
</aside>
