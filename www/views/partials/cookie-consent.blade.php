{{--
    Згода на cookie аналітики: «Дозволити» / «Відхилити». Вибір — localStorage 'cookie_consent' (granted | denied),
    його ж читає partials/analytics до першого запиту. Змінити — посилання «Налаштування cookie» у футері
    (подія open-cookie-consent). Реклами немає — згода лише на аналітику (analytics_storage).
--}}
<div x-data="{
    showCookie: false,
    choose(choice) {
        try { localStorage.setItem('cookie_consent', choice); localStorage.removeItem('cookie_accepted'); } catch (e) {}
        this.showCookie = false;
        if (typeof gtag === 'function') {
            gtag('consent', 'update', { 'analytics_storage': choice });
        }
    },
    init() {
        let choice = null;
        try { choice = localStorage.getItem('cookie_consent') || (localStorage.getItem('cookie_accepted') === 'true' ? 'granted' : null); } catch (e) {}
        if (!choice) setTimeout(() => { this.showCookie = true; }, 1000);
    }
}"
@open-cookie-consent.window="showCookie = true"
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
            <button @click="choose('denied')" class="btn-secondary-cookie btn-sm">{{ t('cookies.decline') }}</button>
            <button @click="choose('granted')" class="btn-primary btn-sm">{{ t('cookies.accept') }}</button>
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

    .btn-secondary-cookie {
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        background: #fff;
        color: #374151;
        font-weight: 600;
    }

    .btn-secondary-cookie:hover {
        background: #f9fafb;
    }

    .btn-sm {
        padding: 0.5rem 1.5rem;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    @media (max-width: 768px) {
        .cookie-content {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
    }
</style>
