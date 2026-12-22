@props(['program'])

<article class="group flex h-full flex-col rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-shadow duration-state-change hover:shadow-md">
    <div class="flex items-start justify-between gap-gutter-sm">
        <span class="flex h-10 w-10 items-center justify-center rounded-base bg-light-primary text-light-on-primary">
            <span class="material-symbols-outlined text-[22px]">school</span>
        </span>
        <x-badge>{{ $program->degree }}</x-badge>
    </div>

    <h3 class="mt-4 font-headline text-title-lg text-light-primary">{{ $program->name }}</h3>
    <p class="mt-2 flex-1 font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>

    <div class="mt-4 flex items-center justify-between gap-2 border-t border-light-outline-variant pt-3">
        <span class="font-body text-body-sm text-light-on-surface-variant">
            {{ $program->degree }} • {{ $program->laboratories_count ?? 0 }} Laboratorium
        </span>
        <a
            href="{{ route('study-programs.index', ['jenjang' => $program->degree]) }}"
            class="inline-flex items-center font-label text-label-md text-light-secondary transition-colors duration-state-change hover:text-light-secondary-container"
            aria-label="Lihat program studi {{ $program->name }}"
        >
            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
        </a>
    </div>
</article>
