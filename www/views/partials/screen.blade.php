{{--
    Скрін з реєстру (content/screens.json) мовою сторінки; не знято цією мовою — українська.
    @include('partials.screen', ['id' => 'cabinet-dashboard', 'class' => '…'])
    'eager' => true — для першого екрана (головна картинка сторінки): без lazy, з високим пріоритетом.
    Є темна версія ({id}.dark.webp, app/Theme/DarkImage) — дві картинки, CSS показує ту, що під тему (app.css,
    .theme-img-light / .theme-img-dark); немає — одна світла для обох тем.
--}}
@php
    $screen = \App\Screens\ScreenRegistry::instance()->image($id);
    $screenEager = $eager ?? false;
    $screenVariants = $screen['dark']
        ? [['image' => $screen, 'theme' => 'theme-img-light'], ['image' => $screen['dark'], 'theme' => 'theme-img-dark']]
        : [['image' => $screen, 'theme' => '']];
@endphp
@foreach ($screenVariants as $variant)
<img src="{{ $variant['image']['src'] }}" alt="{{ t('screens.' . $id) }}"
     @if ($variant['image']['width']) width="{{ $variant['image']['width'] }}" height="{{ $variant['image']['height'] }}" @endif
     @if ($screenEager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
     class="{{ trim($variant['theme'] . ' ' . ($class ?? '')) }}">
@endforeach
