@props(['facility'])

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-lowest transition-shadow duration-state-change hover:shadow-md">
    <x-media :image="$facility->image_path" icon="domain" label="Fasilitas" ratio="aspect-[16/10]" :alt="$facility->name" />

    <div class="flex flex-1 flex-col p-gutter-lg">
        <h3 class="font-headline text-title-lg text-light-primary">{{ $facility->name }}</h3>
        <p class="mt-2 flex-1 font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
    </div>
</article>
