@props(['laboratory'])

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest transition-shadow duration-state-change hover:shadow-md">
    <x-media :image="$laboratory->image_path" icon="science" :label="$laboratory->name" ratio="aspect-[16/10]" :alt="$laboratory->name" />

    <div class="flex flex-1 flex-col p-gutter-lg">
        <p class="font-label text-label-md uppercase tracking-[0.14em] text-light-secondary">{{ $laboratory->studyProgram?->name }}</p>
        <h3 class="mt-1 font-headline text-title-lg text-light-primary">{{ $laboratory->name }}</h3>
        <p class="mt-2 flex-1 font-body text-body-md text-light-on-surface-variant">{{ $laboratory->description }}</p>

        <div class="mt-4 flex flex-wrap gap-x-gutter-md gap-y-1 font-body text-body-sm text-light-on-surface-variant">
            <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">location_on</span>
                {{ $laboratory->location }}
            </span>
            <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">groups</span>
                {{ $laboratory->capacity }} orang
            </span>
        </div>
    </div>

    <div class="flex items-center justify-between gap-2 border-t border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-3">
        <span class="font-label text-label-md text-light-on-surface-variant">{{ $laboratory->head_name }}</span>
        <span class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary">
            Kepala Lab
            <span class="material-symbols-outlined text-[16px]">verified</span>
        </span>
    </div>
</article>
