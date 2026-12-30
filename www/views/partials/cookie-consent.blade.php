{{--
    Попередження про cookie аналітики (Google Analytics працює завжди, partials/analytics) — одна кнопка «Зрозуміло»,
    показується, доки відвідувач її не натиснув (localStorage 'cookie_notice_seen').
--}}
<div x-data="{
    showCookie: false,
    ok() {
        try { localStorage.setItem('cookie_notice_seen', '1'); } catch (e) {}
        this.showCookie = false;
    },
    init() {
        let seen = false;
        try { seen = !!(localStorage.getItem('cookie_notice_seen') || localStorage.getItem('cookie_consent') || localStorage.getItem('cookie_accepted')); } catch (e) {}
        if (!seen) setTimeout(() => { this.showCookie = true; }, 1000);
    }
}"
x-show="showCookie"
x-transition:enter="transition ease-out duration-300"
x-transition:enter-start="opacity-0 translate-y-full"
x-transition:enter-end="opacity-100 translate-y-0"
x-transition:leave="transition ease-in duration-300"
x-transition:leave-start="opacity-100 translate-y-0"
x-transition:leave-end="opacity-0 translate-y-full"
style="display: none;"
role="dialog" aria-live="polite" aria-label="{{ t('cookies.title') }}"
class="cookie-banner">

    <div class="cookie-content">
        <div class="cookie-text">
            <p>🍪 {{ t('cookies.text') }} <a href="{{ lurl('/privacy') }}" target="_blank">{{ t('cookies.privacy_link') }}</a>.</p>
        </div>
        <div class="cookie-actions">
            <button @click="ok()" class="btn-primary btn-sm">{{ t('cookies.accept') }}</button>
        </div>
    </div>

</div>

<style>
    .cookie-banner {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: #ffffff;
        box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.1);
        z-index: 900;
        border-top: 1px solid #e5e7eb;
        padding: 1rem;
    }

    .cookie-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
    }

    .cookie-text p {
        margin: 0;
        font-size: 0.95rem;
        color: #374151;
    }

    .cookie-text a {
        color: #2563eb;
        text-decoration: underline;
    }

    .cookie-actions {
        display: flex;
        gap: 0.75rem;
        flex-shrink: 0;
    }


    .btn-sm {
        padding: 0.5rem 1.5rem;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    /* Темна тема (сторінки з @section('themeable'), views/layout) */
    .dark .cookie-banner { background-color: #0f172a; border-top-color: #1e293b; box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.4); }
    .dark .cookie-text p { color: #cbd5e1; }
    .dark .cookie-text a { color: #60a5fa; }

    @media (max-width: 768px) {
        .cookie-content {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
    }
</style>
