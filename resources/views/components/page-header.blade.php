@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

@php
    $crumbs = $breadcrumbs ?: [['label' => $title]];
@endphp

<header class="bg-light-primary-container text-light-on-primary">
    <div class="mx-auto max-w-7xl px-page-margin-mobile py-10 md:px-page-margin md:py-14">
        <nav class="mb-3 flex flex-wrap items-center gap-1 font-body text-body-sm text-light-on-primary-container" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition-colors duration-state-change hover:text-light-on-primary">Beranda</a>
            @foreach ($crumbs as $crumb)
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                @if (! empty($crumb['url']))
                    <a href="{{ $crumb['url'] }}" class="transition-colors duration-state-change hover:text-light-on-primary">{{ $crumb['label'] }}</a>
                @else
                    <span class="text-light-on-primary" aria-current="page">{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>

        @if ($eyebrow)
            <p class="font-label text-label-md uppercase tracking-[0.18em] text-accent">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-2 font-display text-display-md-mobile text-light-on-primary md:text-display-md">{{ $title }}</h1>
        @if ($description)
            <p class="mt-3 max-w-2xl font-body text-body-lg text-light-on-primary-container">{{ $description }}</p>
        @endif
    </div>
</header>
