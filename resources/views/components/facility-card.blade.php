@props(['facility'])

@php
    $statusVariant = match ($facility['status']) {
        'Tersedia' => 'success',
        'Dipakai' => 'warning',
        default => 'accent',
    };
    $media = $facility['media'];
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest transition-shadow duration-state-change hover:shadow-md">
    <div class="relative">
        <x-media :icon="$media['icon']" :label="$media['label']" :tone="$media['tone']" ratio="aspect-[16/10]" />
        <span class="absolute left-3 top-3">
            <x-badge :variant="$statusVariant">{{ $facility['status'] }}</x-badge>
        </span>
    </div>

    <div class="flex flex-1 flex-col p-gutter-lg">
        <p class="font-mono text-mono-md text-light-on-surface-variant">{{ $facility['code'] }}</p>
        <h3 class="mt-1 font-headline text-title-lg text-light-primary">{{ $facility['name'] }}</h3>
        <p class="mt-2 flex-1 font-body text-body-md text-light-on-surface-variant">{{ $facility['description'] }}</p>

        <div class="mt-4 flex flex-wrap gap-x-gutter-md gap-y-1 font-body text-body-sm text-light-on-surface-variant">
            <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">location_on</span>
                {{ $facility['location'] }}
            </span>
            <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">groups</span>
                {{ $facility['capacity'] }} orang
            </span>
        </div>
    </div>

    <div class="flex items-center justify-between gap-2 border-t border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-3">
        <span class="font-label text-label-md text-light-on-surface-variant">{{ $facility['program'] }}</span>
        <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary transition-colors duration-state-change hover:text-light-secondary-container">
            Lihat Fasilitas
            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
        </a>
    </div>
</article>
