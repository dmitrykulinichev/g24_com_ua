{{-- Пагінація списку статей і гортання з краю екрана (blog/edge-arrows); $basePath, $currentPage, $totalPages --}}
@if($totalPages > 1)
    @php
        $pageUrl = fn (int $p) => lurl($basePath) . ($p > 1 ? '?page=' . $p : '');
        // Номери: перша, остання, поточна ±1; пропуски — «…»
        $pageNumbers = array_values(array_unique(array_filter(
            [1, $currentPage - 1, $currentPage, $currentPage + 1, $totalPages],
            fn ($p) => $p >= 1 && $p <= $totalPages
        )));
        sort($pageNumbers);
    @endphp
    <nav class="mt-14 flex items-center justify-center" aria-label="{{ t('blog.index.pagination') }}">
        <div class="inline-flex items-center gap-1 rounded-2xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200 dark:bg-slate-900 dark:ring-slate-800">
            @if($currentPage > 1)
                <a href="{{ $pageUrl($currentPage - 1) }}" rel="prev" class="inline-flex h-10 items-center gap-1.5 rounded-xl px-3 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                    <span class="hidden sm:inline">{{ t('blog.index.newer') }}</span>
                </a>
            @else
                <span class="inline-flex h-10 items-center gap-1.5 rounded-xl px-3 text-sm font-medium text-slate-300 dark:text-slate-600" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                    <span class="hidden sm:inline">{{ t('blog.index.newer') }}</span>
                </span>
            @endif
            <span class="mx-1 h-6 w-px bg-slate-200 dark:bg-slate-700"></span>
            @foreach($pageNumbers as $i => $p)
                @if($i > 0 && $p - $pageNumbers[$i - 1] > 1)
                    <span class="flex h-10 w-8 items-center justify-center text-slate-400">…</span>
                @endif
                @if($p === $currentPage)
                    <span aria-current="page" class="flex h-10 min-w-[2.5rem] items-center justify-center rounded-xl bg-primary px-3 text-sm font-semibold text-white shadow-md shadow-blue-500/30">{{ $p }}</span>
                @else
                    <a href="{{ $pageUrl($p) }}" aria-label="{{ t('blog.index.page_of', ['page' => $p, 'total' => $totalPages]) }}" class="flex h-10 min-w-[2.5rem] items-center justify-center rounded-xl px-3 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ $p }}</a>
                @endif
            @endforeach
            <span class="mx-1 h-6 w-px bg-slate-200 dark:bg-slate-700"></span>
            @if($currentPage < $totalPages)
                <a href="{{ $pageUrl($currentPage + 1) }}" rel="next" class="inline-flex h-10 items-center gap-1.5 rounded-xl px-3 text-sm font-medium text-slate-700 transition-colors hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                    <span class="hidden sm:inline">{{ t('blog.index.older') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </a>
            @else
                <span class="inline-flex h-10 items-center gap-1.5 rounded-xl px-3 text-sm font-medium text-slate-300 dark:text-slate-600" aria-hidden="true">
                    <span class="hidden sm:inline">{{ t('blog.index.older') }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </span>
            @endif
        </div>
    </nav>
    @include('blog.edge-arrows', [
        'prev' => $currentPage > 1 ? ['href' => $pageUrl($currentPage - 1), 'label' => t('blog.index.newer')] : null,
        'next' => $currentPage < $totalPages ? ['href' => $pageUrl($currentPage + 1), 'label' => t('blog.index.older')] : null,
    ])
@endif
