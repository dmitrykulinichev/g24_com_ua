{{-- Перемикач світлої/темної теми (лише сторінки з @section('themeable'), views/layout): клас .dark на <html>,
     вибір — у localStorage g24-theme. variant: desktop (кнопка-іконка) | mobile (рядок у меню). --}}
<button type="button" onclick="window.g24ToggleTheme()" aria-label="{{ t('theme.toggle') }}" title="{{ t('theme.toggle') }}"
        class="{{ ($variant ?? 'desktop') === 'mobile'
            ? 'mt-2 flex w-full items-center gap-3 rounded-lg px-4 py-3 text-base font-medium text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800'
            : 'flex h-9 w-9 items-center justify-center rounded-full text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
    {{-- Місяць у світлій темі, сонце — у темній --}}
    @include('partials.icon', ['name' => 'moon', 'class' => 'h-5 w-5 dark:hidden', 'stroke' => 1.8])
    @include('partials.icon', ['name' => 'sun', 'class' => 'hidden h-5 w-5 dark:block', 'stroke' => 1.8])
    @if(($variant ?? 'desktop') === 'mobile')
        <span>{{ t('theme.toggle') }}</span>
    @endif
</button>
<script>
    window.g24ToggleTheme = window.g24ToggleTheme || function () {
        var dark = document.documentElement.classList.toggle('dark');
        try { localStorage.setItem('g24-theme', dark ? 'dark' : 'light'); } catch (e) {}
    };
</script>
