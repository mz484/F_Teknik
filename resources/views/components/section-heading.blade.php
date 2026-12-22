@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'href' => null,
    'linkLabel' => null,
    'align' => 'left',
])

<div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between">
    <div class="{{ $align === 'center' ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
        @if ($eyebrow)
            <p class="font-label text-label-md uppercase tracking-[0.18em] text-light-secondary">{{ $eyebrow }}</p>
        @endif
        <h2 class="mt-2 font-headline text-headline-lg text-light-primary md:text-display-md">{{ $title }}</h2>
        @if ($description)
            <p class="mt-3 font-body text-body-lg text-light-on-surface-variant">{{ $description }}</p>
        @endif
    </div>

    @if ($href && $linkLabel)
        <a
            href="{{ $href }}"
            class="inline-flex shrink-0 items-center gap-1 font-label text-label-lg text-light-secondary transition-colors duration-state-change hover:text-light-secondary-container"
        >
            {{ $linkLabel }}
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    @endif
</div>
