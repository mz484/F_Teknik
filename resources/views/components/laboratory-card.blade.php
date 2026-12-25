@props(['laboratory'])

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest transition-shadow duration-state-change hover:shadow-md">
    <x-media :image="$laboratory->displayImage()" icon="science" :label="$laboratory->name" ratio="aspect-[16/10]" :alt="$laboratory->name" />

    <div class="flex flex-1 flex-col gap-gutter-sm p-gutter-lg">
        <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $laboratory->labCode() }}</span>
            <x-badge :variant="$laboratory->availabilityBadgeVariant()">{{ $laboratory->availabilityStatus() }}</x-badge>
        </div>

        <h3 class="font-headline text-title-lg text-light-primary">{{ $laboratory->name }}</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ str($laboratory->description)->limit(120) }}</p>

        <div class="mt-auto flex flex-wrap items-center gap-gutter-md pt-gutter-xs text-light-on-surface-variant">
            <span class="inline-flex items-center gap-1 font-body text-body-sm">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">location_on</span>
                {{ $laboratory->location }}
            </span>
            <span class="inline-flex items-center gap-1 font-body text-body-sm tabular-nums">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">groups</span>
                {{ $laboratory->capacity }} Kursi
            </span>
        </div>
    </div>

    <div class="flex items-center justify-between gap-gutter-sm border-t border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-gutter-md">
        <span class="font-label text-label-md text-light-on-surface-variant">{{ $laboratory->studyProgram?->name ?? 'Fakultas Teknik' }}</span>
        <a href="{{ route('laboratories.show', $laboratory) }}" class="rounded bg-light-primary px-3.5 py-2 font-label text-label-md text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
            Detail &amp; Jadwal
        </a>
    </div>
</article>
