{{-- Гортання з краю екрана (лише десктоп): курсор біля лівого/правого краю — з'являється стрілка; також клавіші ← →.
     $prev / $next — ['href' => …, 'label' => …] або null; ліворуч — новіше, праворуч — старіше (як у пагінації). --}}
@if(!empty($prev) || !empty($next))
    @foreach(['prev' => $prev ?? null, 'next' => $next ?? null] as $side => $link)
        @if($link)
            <a href="{{ $link['href'] }}" data-edge="{{ $side }}" rel="{{ $side }}" aria-label="{{ $link['label'] }}"
               class="blog-edge-arrow group fixed top-1/2 z-40 hidden -translate-y-1/2 items-center gap-3 lg:flex {{ $side === 'prev' ? 'left-4 flex-row' : 'right-4 flex-row-reverse' }}">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/95 text-slate-900 shadow-xl ring-1 ring-slate-200 backdrop-blur dark:bg-slate-800/95 dark:text-white dark:ring-slate-700 transition group-hover:bg-primary group-hover:text-white group-hover:ring-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $side === 'prev' ? 'M15.75 19.5L8.25 12l7.5-7.5' : 'M8.25 4.5l7.5 7.5-7.5 7.5' }}" /></svg>
                </span>
                <span class="max-w-[14rem] rounded-xl bg-slate-900/90 px-3 py-2 text-sm font-medium leading-snug text-white opacity-0 shadow-lg transition-opacity group-hover:opacity-100">{{ $link['label'] }}</span>
            </a>
        @endif
    @endforeach
    <script>
        (function () {
            const arrows = { prev: document.querySelector('[data-edge="prev"]'), next: document.querySelector('[data-edge="next"]') };
            const zone = 120; // px від краю, де з'являється стрілка
            document.addEventListener('mousemove', (e) => {
                arrows.prev && arrows.prev.classList.toggle('is-visible', e.clientX < zone);
                arrows.next && arrows.next.classList.toggle('is-visible', e.clientX > window.innerWidth - zone);
            });
            document.addEventListener('mouseleave', () => Object.values(arrows).forEach((a) => a && a.classList.remove('is-visible')));
            // Клавіші ← → — коли не друкують у полі (пошук)
            document.addEventListener('keydown', (e) => {
                if (e.altKey || e.ctrlKey || e.metaKey || e.shiftKey || /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName) || e.target.isContentEditable) return;
                const a = e.key === 'ArrowLeft' ? arrows.prev : e.key === 'ArrowRight' ? arrows.next : null;
                if (a) window.location.href = a.href;
            });
        })();
    </script>
@endif
