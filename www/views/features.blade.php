@extends('layout')

{{-- Питання сторінки (features.faq.items): ті самі тексти — у FAQPage; у мові без перекладу — порожній масив, без блоку й розмітки --}}
@php($faqItems = t_list('features.faq.items'))

@if($faqItems)
    @push('scripts')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn ($item) => [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
        ], $faqItems),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endpush
@endif

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-slate-900 text-white py-20 lg:py-28 overflow-hidden pt-32 lg:pt-40">
        <div class="absolute inset-0 bg-[url('/assets/img/grid.svg')] opacity-10"></div>

        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl mb-6">{{ t('features.hero.title') }}</h1>
            <p class="text-xl text-slate-300 max-w-2xl mx-auto">{{ t('features.hero.subtitle') }}</p>
        </div>
    </section>

    {{-- Вступ: що це за система (текст для пошуку, а не лише перелік функцій); у мові без перекладу — порожній масив, блоку немає --}}
    @php($introParagraphs = t_list('features.intro.paragraphs'))
    @if($introParagraphs)
        <section class="bg-white py-14 border-b border-slate-200">
            <div class="container mx-auto px-4 max-w-3xl">
                <h2 class="text-2xl font-bold text-slate-900 mb-5">{{ t('features.intro.title') }}</h2>
                <div class="space-y-4 text-lg leading-relaxed text-slate-700">
                    @foreach($introParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Features List -->
    <section class="bg-slate-50 py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <div class="space-y-16">
                @foreach($features as $categoryName => $category)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <!-- Header -->
                        <div class="p-6 md:p-8 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row md:items-center gap-4 md:gap-6">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-2xl text-white shadow-md">
                                {!! $category['icon'] !!}
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-slate-900">{{ $categoryName }}</h2>
                                @if(isset($category['slogan']))
                                    <p class="text-slate-600 mt-1">{{ $category['slogan'] }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Пункти й скрін розділу (сторони чергуються) -->
                        <div class="p-6 md:p-8 grid grid-cols-1 lg:grid-cols-5 gap-8 items-center">
                            <dl class="lg:col-span-2 grid grid-cols-1 gap-y-6 {{ $loop->even ? 'lg:order-2' : '' }}">
                                @foreach($category['items'] as $item)
                                    <div class="relative pl-8">
                                        <dt class="font-bold text-slate-900 text-base flex items-center mb-2">
                                            <svg class="absolute left-0 top-1 h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            {{ $item['title'] }}
                                        </dt>
                                        <dd class="text-sm leading-relaxed text-slate-600">{{ $item['desc'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                            @if ($category['screen'])
                                <div class="lg:col-span-3 {{ $loop->even ? 'lg:order-1' : '' }}">
                                    {{-- Кабінет — широкий кадр з рамкою; застосунок — телефон уже в рамці, лише обмежити висоту --}}
                                    @include('partials.screen', ['id' => $category['screen'], 'class' => str_starts_with($category['screen'], 'app-')
                                        ? 'mx-auto h-auto max-h-[560px] w-auto max-w-full'
                                        : 'w-full h-auto rounded-xl border border-slate-200 shadow-md'])
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    @if($faqItems)
        <section class="bg-white py-16 border-t border-slate-200">
            <div class="container mx-auto px-4 max-w-3xl">
                <h2 class="text-3xl font-bold text-slate-900 text-center mb-10">{{ t('features.faq.title') }}</h2>
                <div class="space-y-4" x-data="{ active: null }">
                    @foreach($faqItems as $faqIndex => $faqItem)
                        <div class="border border-slate-200 rounded-lg overflow-hidden">
                            <button @click="active = (active === {{ $faqIndex }} ? null : {{ $faqIndex }})" class="w-full px-6 py-4 text-left bg-slate-50 hover:bg-slate-100 flex justify-between items-center gap-4 font-semibold text-slate-900 transition duration-200">
                                <span>{{ $faqItem['q'] }}</span>
                                <span x-text="active === {{ $faqIndex }} ? '−' : '+'" class="text-xl"></span>
                            </button>
                            <div x-show="active === {{ $faqIndex }}" x-collapse class="px-6 py-4 text-slate-600 border-t border-slate-200 bg-white">
                                {{ $faqItem['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <div class="bg-white border-t border-slate-200 py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-slate-900 mb-4">{{ t('features.cta.title') }}</h2>
            <p class="text-slate-600 mb-8 max-w-2xl mx-auto text-lg">{{ t('features.cta.text') }}</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ lurl('/pricing') }}" class="inline-block bg-blue-600 text-white font-bold text-lg px-8 py-3 rounded-xl shadow-lg hover:bg-blue-700 transition duration-300">
                    {{ t('features.cta.start') }}
                </a>
                <a href="{{ \App\SectionSite\SectionSites::help()->sectionUrl(lurl('/help')) }}" class="inline-block text-slate-700 font-semibold text-lg px-8 py-3 hover:text-blue-600 transition duration-300">
                    {{ t('features.cta.docs') }}
                </a>
            </div>
        </div>
    </section>
@endsection