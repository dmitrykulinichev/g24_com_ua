{{--
    Пошук по блогу: компактне поле-кнопка в шапці списку, вікно пошуку — по кліку, ⌘K / Ctrl+K або «/».
    Результати — /api/blog/search (SearchController@searchBlog), лише текст (x-text), стрілки ↑↓ і Enter, Esc закриває.
--}}
<div x-data="blogSearch()" @keydown.window="onKey($event)" class="w-full sm:w-72">
    <button type="button" @click="show()"
            class="flex w-full items-center gap-3 rounded-xl bg-white px-3.5 py-2.5 text-sm text-slate-500 shadow-sm ring-1 ring-slate-200 transition hover:ring-slate-300 dark:bg-slate-900 dark:text-slate-400 dark:ring-slate-800 dark:hover:ring-slate-700">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4 shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
        <span class="flex-1 text-left">{{ t('blog.search.placeholder') }}</span>
        <kbd class="hidden rounded-md border border-slate-200 bg-slate-50 px-1.5 py-0.5 font-sans text-xs text-slate-500 sm:inline dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400" x-text="isMac ? '⌘K' : 'Ctrl K'">⌘K</kbd>
    </button>

    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-[1100] flex items-start justify-center px-4 pt-[10vh] sm:pt-[14vh]" role="dialog" aria-modal="true" aria-label="{{ t('blog.search.placeholder') }}">
            <div x-show="open" x-transition.opacity class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm dark:bg-black/60" @click="hide()"></div>
            <div x-show="open" x-transition.scale.95.origin.top
                 class="relative w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-slate-800">
                <div class="flex items-center gap-3 border-b border-slate-100 px-4 dark:border-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5 shrink-0 text-slate-400"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <input x-ref="input" x-model="query" @input.debounce.250ms="search()" type="search" autocomplete="off"
                           placeholder="{{ t('blog.search.placeholder') }}"
                           class="h-14 flex-1 border-0 bg-transparent text-base [&::-webkit-search-cancel-button]:hidden text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-0 dark:text-white">
                    <button type="button" @click="hide()" class="rounded-md border border-slate-200 px-1.5 py-0.5 text-xs text-slate-500 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-400 dark:hover:bg-slate-800" aria-label="{{ t('blog.search.close') }}">Esc</button>
                </div>
                <div class="max-h-[60vh] overflow-y-auto p-2">
                    <p x-show="query.trim().length < 2" class="px-3 py-6 text-center text-sm text-slate-500 dark:text-slate-400">{{ t('blog.search.hint') }}</p>
                    <p x-show="query.trim().length >= 2 && !loading && results.length === 0" class="px-3 py-6 text-center text-sm text-slate-500 dark:text-slate-400">{{ t('search.nothing_found') }}</p>
                    <ul x-show="results.length > 0">
                        <template x-for="(item, i) in results" :key="item.slug">
                            <li>
                                <a :href="url(item)" @mouseenter="active = i"
                                   class="block rounded-xl px-3 py-2.5 transition-colors"
                                   :class="active === i ? 'bg-blue-50 dark:bg-slate-800' : ''">
                                    <span class="block text-sm font-semibold text-slate-900 dark:text-white" x-text="item.title"></span>
                                    <span class="mt-0.5 block truncate text-xs text-slate-500 dark:text-slate-400" x-text="item.snippet"></span>
                                </a>
                            </li>
                        </template>
                    </ul>
                </div>
                <div class="hidden items-center gap-4 border-t border-slate-100 px-4 py-2.5 text-xs text-slate-400 sm:flex dark:border-slate-800">
                    <span><kbd class="font-sans">↑</kbd> <kbd class="font-sans">↓</kbd></span>
                    <span><kbd class="font-sans">↵</kbd></span>
                    <span><kbd class="font-sans">Esc</kbd></span>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function blogSearch() {
        return {
            open: false,
            query: '',
            results: [],
            active: 0,
            loading: false,
            isMac: /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent),
            show() {
                this.open = true;
                document.documentElement.classList.add('overflow-hidden');
                this.$nextTick(() => this.$refs.input && this.$refs.input.focus());
            },
            hide() {
                this.open = false;
                document.documentElement.classList.remove('overflow-hidden');
            },
            url(item) {
                return {!! json_encode(lurl('/blog/')) !!} + item.slug + '?highlight=' + encodeURIComponent(this.query.trim());
            },
            search() {
                const q = this.query.trim();
                if (q.length < 2) { this.results = []; return; }
                this.loading = true;
                apiFetch('/api/blog/search?q=' + encodeURIComponent(q))
                    .then((r) => r.json())
                    .then((data) => { if (q === this.query.trim()) { this.results = Array.isArray(data) ? data : []; this.active = 0; } })
                    .catch(() => { this.results = []; })
                    .finally(() => { this.loading = false; });
            },
            onKey(e) {
                const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName) || e.target.isContentEditable;
                if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); this.open ? this.hide() : this.show(); return; }
                if (!this.open && e.key === '/' && !typing) { e.preventDefault(); this.show(); return; }
                if (!this.open) return;
                if (e.key === 'Escape') { this.hide(); }
                else if (e.key === 'ArrowDown') { e.preventDefault(); this.active = Math.min(this.active + 1, this.results.length - 1); }
                else if (e.key === 'ArrowUp') { e.preventDefault(); this.active = Math.max(this.active - 1, 0); }
                else if (e.key === 'Enter' && this.results[this.active]) { e.preventDefault(); window.location.href = this.url(this.results[this.active]); }
            },
        };
    }
</script>
