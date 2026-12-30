{{-- Перелінковка (App\Seo\RelatedLinks): $groups — list<{title, links: list<{href, title}>}>; порожні групи не показуються --}}
@php($groups = array_values(array_filter($groups ?? [], fn ($g) => !empty($g['links']))))
@if($groups)
    <nav class="mt-12 grid gap-8 border-t border-slate-100 pt-8 dark:border-slate-800{{ count($groups) > 1 ? " sm:grid-cols-2" : "" }}" aria-label="{{ $groups[0]['title'] }}">
        @foreach($groups as $group)
            <div>
                <p class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ $group['title'] }}</p>
                <ul class="space-y-2">
                    @foreach($group['links'] as $link)
                        <li><a href="{{ $link['href'] }}" class="text-primary hover:underline dark:text-blue-400">{{ $link['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
@endif
